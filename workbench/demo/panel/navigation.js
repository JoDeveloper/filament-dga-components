export function initLogin(root, ar) {
    const toggle = root.querySelector('#reveal')
    const password = root.querySelector('#sample-password')
    toggle.onclick = () => {
        password.type = password.type === 'password' ? 'text' : 'password'
        toggle.setAttribute('aria-pressed', String(password.type === 'text'))
    }
    root.querySelector('#login-preview').onclick = () => {
        root.querySelector('#login-status').textContent = ar
            ? 'اكتملت المعاينة. لم تُنشأ جلسة ولم تُحفظ أي بيانات.'
            : 'Preview complete. No session was created or data saved.'
    }
}

export function initNavigation(root, ar) {
    const theme = document.getElementById('theme')
    const modes = root.querySelectorAll('[data-mode]')
    function reflectMode() {
        for (const option of modes) {
            const chosen = option.dataset.mode === theme.value
            option.classList.toggle('fi-active', chosen)
            option.setAttribute('aria-pressed', String(chosen))
        }
    }
    reflectMode()
    theme.addEventListener('change', reflectMode)
    for (const option of modes) {
        option.onclick = () => {
            theme.value = option.dataset.mode
            theme.dispatchEvent(new Event('change'))
        }
    }
    const close = (menu) => {
        menu.open = false
        menu.querySelector('summary').focus()
    }
    for (const menu of root.querySelectorAll('.sample-menu')) {
        menu.onkeydown = (event) => {
            if (event.key === 'Escape') close(menu)
        }
    }
    const spaces = root.querySelectorAll('[data-workspace]')
    for (const space of spaces) {
        space.onclick = () => {
            for (const item of spaces) item.setAttribute('aria-pressed', String(item === space))
            root.querySelector('#workspace').textContent = space.textContent
            close(space.closest('details'))
        }
    }
    root.querySelector('#search-demo').onclick = () => document.getElementById('find').click()
    root.querySelector('#related').onchange = (event) => {
        if (event.target.value) location.hash = (ar ? '#ar/' : '#') + event.target.value
    }
    return () => theme.removeEventListener('change', reflectMode)
}
