// Small page interactions, kept in an external file like the practice project.
const selectAll = document.getElementById('select-all');
if (selectAll) {
    selectAll.addEventListener('change', function () {
        document.querySelectorAll('input[name="selected[]"]').forEach(function (checkbox) {
            checkbox.checked = selectAll.checked;
        });
    });
}
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!confirm(form.dataset.confirm)) event.preventDefault();
    });
});
document.querySelectorAll('[data-scroll-gallery]').forEach(function (button) {
    button.addEventListener('click', function () {
        const gallery = document.querySelector('.gallery-images');
        gallery.scrollBy({left: Number(button.dataset.scrollGallery) * 150});
    });
});

// Form validation follows the course practice: form fields and error spans.
let form = document.user_form;
if (form != undefined) {
    let fields = [form.username, form.password, form.cpassword, form.fullname, form.email, form.business_name, form.agree];
    fields.forEach(function (item) {
        if (item == undefined) return;
        let span = document.createElement('span');
        span.classList.add('error');
        item.parentNode.append(span);
    });
    form.addEventListener('submit', function (event) {
        fields.forEach(function (item) {
            if (item == undefined) return;
            let message = '';
            if (item.type == 'checkbox' ? !item.checked : item.value.trim() == '') {
                message = item.type == 'checkbox' ? 'Please agree to the terms and conditions.' : 'This field is mandatory.';
            } else if (item == form.email && !item.validity.valid) {
                message = 'Enter a valid email address.';
            } else if (item == form.cpassword && item.value != form.password.value) {
                message = 'Passwords do not match.';
            }
            item.parentNode.querySelector('.error').innerText = message;
            if (message) event.preventDefault();
        });
    });
    form.addEventListener('input', function (event) {
        let span = event.target.parentNode.querySelector('.error');
        if (span) span.innerText = '';
    });
}
