document.querySelector('.password-toggle')?.addEventListener('click', function () {
    const password = document.querySelector('#password');
    const showing = password.type === 'text';
    password.type = showing ? 'password' : 'text';
    this.setAttribute('aria-pressed', showing ? 'false' : 'true');
    this.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
});

if (window.toastr) {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: 'toast-top-right',
        timeOut: 4000,
    };

    const error = document.getElementById('login-error');
    if (error) toastr.error(error.dataset.message);
}
