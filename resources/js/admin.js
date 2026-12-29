import axios from 'axios';

const sidebar = document.querySelector('#admin-sidebar');
const sidebarOverlay = document.querySelector('#sidebar-overlay');
const toast = document.querySelector('#admin-toast');
let toastTimeout;

function showToast(message, isError = false) {
    if (!toast) {
        return;
    }

    toast.textContent = message;
    toast.classList.remove('hidden', 'bg-emerald-700', 'bg-rose-700');
    toast.classList.add(isError ? 'bg-rose-700' : 'bg-emerald-700');
    window.clearTimeout(toastTimeout);
    toastTimeout = window.setTimeout(() => toast.classList.add('hidden'), 4200);
}

function getErrorMessage(error) {
    const errors = error.response?.data?.errors;
    const firstFieldError = errors ? Object.values(errors).flat()[0] : null;

    return firstFieldError
        || error.response?.data?.message
        || 'Something went wrong. Please try again.';
}

function closeSidebar() {
    sidebar?.classList.add('-translate-x-full');
    sidebarOverlay?.classList.add('hidden');
}

document.querySelector('#sidebar-toggle')?.addEventListener('click', () => {
    sidebar?.classList.toggle('-translate-x-full');
    sidebarOverlay?.classList.toggle('hidden');
});

sidebarOverlay?.addEventListener('click', closeSidebar);

document.querySelector('#theme-toggle')?.addEventListener('click', () => {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('admin-theme', isDark ? 'dark' : 'light');
});

document.querySelectorAll('[data-axios-form]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const submitButton = form.querySelector('[type="submit"]');
        const originalLabel = submitButton?.textContent;
        const method = (form.dataset.method || form.method || 'POST').toLowerCase();
        const isMultipart = form.enctype === 'multipart/form-data';
        let payload = isMultipart
            ? new FormData(form)
            : Object.fromEntries(new FormData(form).entries());

        if (isMultipart) {
            const shouldClearImage = payload.get('_clear_image') === '1';

            payload.delete('_clear_image');

            if (shouldClearImage) {
                payload.set('image', '');
            }
        }

        if (isMultipart && method !== 'post') {
            payload.set('_method', method.toUpperCase());
        }

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Saving…';
        }

        try {
            const response = await axios({
                url: form.action,
                method: isMultipart ? 'post' : method,
                data: payload,
                headers: isMultipart ? { 'Content-Type': 'multipart/form-data' } : {},
            });

            if (form.dataset.redirect) {
                const recordId = response.data?.data?.id;
                const destination = form.dataset.redirect.replace(':id', recordId ?? '');
                window.location.assign(destination);
                return;
            }

            if (form.dataset.successUrl) {
                window.location.assign(form.dataset.successUrl);
                return;
            }

            if (form.dataset.reload === 'true') {
                window.location.reload();
                return;
            }

            form.reset();
            showToast(response.data?.message || 'Changes saved.');
        } catch (error) {
            showToast(getErrorMessage(error), true);
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = originalLabel;
            }
        }
    });
});

document.querySelectorAll('[data-axios-delete]').forEach((button) => {
    button.addEventListener('click', async () => {
        if (!window.confirm(button.dataset.confirm || 'Delete this item? This action cannot be undone.')) {
            return;
        }

        button.disabled = true;

        try {
            const response = await axios.delete(button.dataset.axiosDelete);

            if (button.dataset.redirect) {
                window.location.assign(button.dataset.redirect);
                return;
            }

            if (button.dataset.reload === 'true') {
                window.location.reload();
                return;
            }

            button.closest('[data-removable]')?.remove();
            showToast(response.data?.message || 'Item deleted.');
        } catch (error) {
            showToast(getErrorMessage(error), true);
        } finally {
            button.disabled = false;
        }
    });
});

function getVariantBase(form) {
    const productSelect = form.querySelector('[data-variant-product]');

    if (productSelect && form.dataset.productsBase) {
        return productSelect.value
            ? `${form.dataset.productsBase}/${productSelect.value}/variants`
            : '#';
    }

    return form.dataset.variantBase || '#';
}

document.querySelectorAll('[data-variant-product]').forEach((productSelect) => {
    productSelect.addEventListener('change', () => {
        const form = productSelect.closest('form');

        if (form && form.dataset.method !== 'put') {
            form.action = getVariantBase(form);
        }
    });
});

document.querySelectorAll('[data-variant-edit]').forEach((button) => {
    button.addEventListener('click', () => {
        const form = document.querySelector('#variant-form');

        if (!form) {
            return;
        }

        const productSelect = form.querySelector('[data-variant-product]');

        if (productSelect) {
            productSelect.value = button.dataset.productId;
            productSelect.disabled = true;
        }

        const variantBase = button.dataset.variantBase || getVariantBase(form);

        form.action = `${variantBase}/${button.dataset.variantId}`;
        form.dataset.method = 'put';
        form.querySelector('[name="size"]').value = button.dataset.size;
        form.querySelector('[name="color"]').value = button.dataset.color;
        form.querySelector('[name="stock"]').value = button.dataset.stock;
        form.querySelector('#variant-form-title').textContent = 'Edit variant';
        form.querySelector('#variant-cancel')?.classList.remove('hidden');
        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
});

document.querySelector('#variant-cancel')?.addEventListener('click', () => {
    const form = document.querySelector('#variant-form');

    if (!form) {
        return;
    }

    const productSelect = form.querySelector('[data-variant-product]');

    if (productSelect) {
        productSelect.disabled = false;
    }

    form.dataset.method = 'post';
    form.reset();
    form.action = getVariantBase(form);
    form.querySelector('#variant-form-title').textContent = 'Add a variant';
    form.querySelector('#variant-cancel').classList.add('hidden');
});

document.querySelectorAll('[data-order-status]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const button = form.querySelector('[type="submit"]');
        button.disabled = true;

        try {
            const response = await axios.patch(form.action, {
                status: form.querySelector('[name="status"]').value,
            });

            showToast(response.data?.message || 'Order status updated.');
            window.setTimeout(() => window.location.reload(), 500);
        } catch (error) {
            showToast(getErrorMessage(error), true);
        } finally {
            button.disabled = false;
        }
    });
});

document.querySelectorAll('[data-payment-confirm]').forEach((button) => {
    button.addEventListener('click', async () => {
        if (!window.confirm('Confirm that cash was received for this delivered order?')) {
            return;
        }

        button.disabled = true;

        try {
            const response = await axios.patch(button.dataset.paymentConfirm, {
                payment_status: 'paid',
            });

            showToast(response.data?.message || 'Payment confirmed.');
            window.setTimeout(() => window.location.reload(), 500);
        } catch (error) {
            showToast(getErrorMessage(error), true);
            button.disabled = false;
        }
    });
});

document.querySelectorAll('[data-order-row]').forEach((row) => {
    row.addEventListener('click', (event) => {
        if (event.target.closest('a, button, input, select, textarea, form, label')) {
            return;
        }

        window.location.assign(row.dataset.orderRow);
    });
});
