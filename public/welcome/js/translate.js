/* English <-> Bangla switch, translated by Google Translate.
   Every [data-lang-toggle] button on the page works. Google's script is fetched only when Bangla is wanted, and
   without blocking: where Google cannot be reached (firewall, ad blocker) the page still works, in English. */
(function () {
    var KEY = 'siteLanguage', GIVE_UP_AFTER = 15000;
    var root = document.documentElement;
    var requested = false, timer = null, choice = saved();

    function saved() {
        try { return localStorage.getItem(KEY) === 'bn' ? 'bn' : 'en'; }
        catch (e) { return /googtrans=\/en\/bn/.test(document.cookie) ? 'bn' : 'en'; }
    }

    function isBangla() { return root.classList.contains('translated-ltr'); }

    // Google reads this cookie when it starts. It may have been left on a parent domain too, so clear them all.
    function setCookie(language) {
        var expired = 'googtrans=;path=/;expires=Thu, 01 Jan 1970 00:00:00 GMT';
        var parts = location.hostname.split('.');
        document.cookie = expired;
        for (; parts.length > 1; parts.shift()) { document.cookie = expired + ';domain=.' + parts.join('.'); }
        if (language === 'bn') { document.cookie = 'googtrans=/en/bn;path=/;SameSite=Lax'; }
    }

    function label(language) {
        document.querySelectorAll('[data-lang-toggle]').forEach(function (button) {
            button.textContent = language === 'bn' ? 'বাংলা' : 'English';
        });
    }

    // Google's own hidden language list; it is filled a moment after it appears
    function pick(language) {
        var select = document.querySelector('select.goog-te-combo');
        if (!select || !select.querySelector('option[value="' + language + '"]')) { return false; }
        select.value = language;
        select.dispatchEvent(new Event('change', { bubbles: true }));
        return true;
    }

    function loadGoogle() {
        if (requested) { return; }
        requested = true;
        var holder = document.createElement('div');
        holder.id = 'google_translate_element';
        document.body.appendChild(holder);
        window.googleTranslateElementInit = function () {
            new google.translate.TranslateElement(
                { pageLanguage: 'en', includedLanguages: 'en,bn', autoDisplay: false }, holder.id);
        };
        var script = document.createElement('script');
        script.async = true;
        script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
        script.onerror = function () { requested = false; script.remove(); holder.remove(); };
        document.head.appendChild(script);
    }

    function notice(text) {
        var box = document.createElement('div');
        box.className = 'lang-notice notranslate';
        box.setAttribute('role', 'status');
        box.textContent = text;
        document.body.appendChild(box);
        setTimeout(function () { box.remove(); }, 7000);
    }

    // Keeps asking until the page really is in Bangla: one single try is lost when Google is slow
    function toBangla(clicked) {
        var started = Date.now(), asked = 0;
        clearInterval(timer);
        setCookie('bn');
        label('bn');
        loadGoogle();
        timer = setInterval(function () {
            var waited = Date.now() - started;
            if (isBangla()) { clearInterval(timer); return; }
            if (waited > GIVE_UP_AFTER) {
                clearInterval(timer);
                label('en');
                if (clicked) { notice('বাংলা অনুবাদ লোড হয়নি। ইন্টারনেট বা অ্যাড ব্লকার দেখে আবার চেষ্টা করুন।'); }
                return;
            }
            if (waited - asked > 2000) { asked = waited; pick('bn'); }
        }, 250);
    }

    function toEnglish() {
        clearInterval(timer);
        setCookie('en');
        label('en');
        if (!requested) { return; }
        pick('en');                     // puts the English back without losing what was typed in a form
        setTimeout(function () {
            setCookie('en');
            if (choice === 'en' && isBangla()) { location.reload(); }
        }, 2000);
    }

    document.addEventListener('click', function (event) {
        var button = event.target.closest && event.target.closest('[data-lang-toggle]');
        if (!button) { return; }
        event.preventDefault();
        choice = button.textContent.trim() === 'English' ? 'bn' : 'en';
        try { localStorage.setItem(KEY, choice); } catch (e) {}
        if (choice === 'bn') { toBangla(true); } else { toEnglish(); }
    });

    function start() {
        // initials, phone numbers and emails are not words
        document.querySelectorAll('.rp-avatar, a[href^="tel:"], a[href^="mailto:"]').forEach(function (el) {
            el.classList.add('notranslate');
        });
        if (choice === 'bn') { toBangla(false); } else { setCookie('en'); }
    }
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', start); } else { start(); }
})();
