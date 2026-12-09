(() => {
    const isIos = /iPad|iPhone|iPod/.test(navigator.userAgent)
        || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const isAndroid = /Android/i.test(navigator.userAgent);

    if (!window.isSecureContext || (!isIos && !isAndroid)) {
        return;
    }

    const standalone = window.matchMedia('(display-mode: standalone)');
    let installed = standalone.matches || navigator.standalone === true;
    let installPrompt = null;
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'bem-install-button';
    button.textContent = 'Install App';
    button.hidden = installed;
    button.setAttribute('aria-haspopup', 'dialog');

    const dialog = document.createElement('dialog');
    dialog.className = 'bem-install-dialog';
    dialog.setAttribute('aria-labelledby', 'bem-install-title');
    dialog.setAttribute('aria-describedby', 'bem-install-instructions');
    dialog.innerHTML = `
        <h2 id="bem-install-title">Install BEM Transport</h2>
        <p id="bem-install-instructions"></p>
        <form method="dialog"><button type="submit" autofocus>Got it</button></form>
    `;
    const instructions = dialog.querySelector('p');
    const showInstructions = (message) => {
        instructions.textContent = message;
        if (!dialog.open) {
            dialog.showModal();
        }
    };

    const hideInstalled = () => {
        installed = true;
        installPrompt = null;
        button.hidden = true;
        if (dialog.open) {
            dialog.close();
        }
    };

    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        if (!installed) {
            installPrompt = event;
        }
    });
    window.addEventListener('appinstalled', hideInstalled);
    standalone.addEventListener('change', (event) => {
        if (event.matches) {
            hideInstalled();
        }
    });

    button.addEventListener('click', async () => {
        if (installed) {
            return;
        }
        if (isIos) {
            showInstructions('In Safari, tap Share (the square with an arrow), then Add to Home Screen. You may need to scroll down or tap More. If shown, leave Open as Web App enabled, then tap Add. If you are in another app or browser, open this page in Safari first.');
            return;
        }
        if (!installPrompt) {
            showInstructions('In Chrome on Android, open the three-dot menu and select Install app or Add to Home screen, then confirm. If you are inside another app, open this page in Chrome first. Installation options depend on your browser.');
            return;
        }

        const prompt = installPrompt;
        installPrompt = null;
        button.disabled = true;
        try {
            await prompt.prompt();
            const choice = await prompt.userChoice;
            if (choice.outcome === 'accepted') {
                hideInstalled();
            }
        } catch (error) {
            console.error('BEM Transport installation prompt failed:', error);
            showInstructions('The install prompt could not open. In Chrome, use the three-dot menu and choose Install app or Add to Home screen to try again.');
        } finally {
            button.disabled = false;
        }
    });

    document.body.append(button, dialog);
})();
