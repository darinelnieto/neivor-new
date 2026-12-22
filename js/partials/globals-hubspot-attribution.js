// HubSpot attribution: runs on every page.
// - Saves first touch (localStorage) and last touch (sessionStorage).
// - Exposes window.neivorAttribution for the HubSpot forms:
//   getUtk(): hubspotutk cookie, fill(form): hidden attribution fields.
(function () {
    var attributionKeys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid', 'msclkid'];

    function storageGet(storageName, key) {
        try {
            return JSON.parse(window[storageName].getItem(key) || 'null');
        } catch (error) {
            return null;
        }
    }

    function storageSet(storageName, key, value) {
        try {
            window[storageName].setItem(key, JSON.stringify(value));
        } catch (error) {
            return;
        }
    }

    function readCurrentTouch() {
        var params = new URLSearchParams(window.location.search);
        var touch = {
            referrer: document.referrer || '',
            landing_page: window.location.href,
            timestamp: new Date().toISOString()
        };
        attributionKeys.forEach(function (key) {
            touch[key] = params.get(key) || '';
        });
        return touch;
    }

    function hasCampaignData(touch) {
        return attributionKeys.some(function (key) {
            return Boolean(touch[key]);
        });
    }

    function isExternalReferrer(referrer) {
        if (!referrer) {
            return false;
        }
        try {
            return new URL(referrer).hostname !== window.location.hostname;
        } catch (error) {
            return false;
        }
    }

    // Plain-language source names (the client reads them in HubSpot and GA4).
    function guessSource(touch) {
        if (!touch) {
            return 'Desconocido';
        }
        if (touch.gclid || touch.msclkid || /cpc|ppc|paid/i.test(touch.utm_medium)) {
            return 'Pauta';
        }
        if (/email|correo|newsletter/i.test(touch.utm_medium)) {
            return 'Email';
        }
        if (touch.fbclid || /social/i.test(touch.utm_medium)) {
            return 'Redes sociales';
        }
        if (touch.utm_source) {
            return 'Campaña: ' + touch.utm_source;
        }
        if (/google\.|bing\.|yahoo\.|duckduckgo\.|ecosia\./i.test(touch.referrer)) {
            return 'Búsqueda orgánica';
        }
        if (/chatgpt\.com|openai\.com|perplexity\.ai|gemini\.google|copilot\.microsoft|claude\.ai/i.test(touch.referrer)) {
            return 'Inteligencia artificial';
        }
        if (/facebook\.|instagram\.|linkedin\.|lnkd\.in|t\.co|twitter\.|x\.com|tiktok\./i.test(touch.referrer)) {
            return 'Redes sociales';
        }
        if (isExternalReferrer(touch.referrer)) {
            return 'Otro sitio web';
        }
        return 'Directo';
    }

    function captureAttribution() {
        var touch = readCurrentTouch();
        var isNewEntry = isExternalReferrer(touch.referrer) || hasCampaignData(touch);

        if (!storageGet('localStorage', 'kd_first_touch')) {
            storageSet('localStorage', 'kd_first_touch', touch);
        }
        if (!storageGet('sessionStorage', 'kd_last_touch') || isNewEntry) {
            storageSet('sessionStorage', 'kd_last_touch', touch);
        }
    }

    function getTouches() {
        var currentTouch = readCurrentTouch();
        var firstTouch = storageGet('localStorage', 'kd_first_touch') || currentTouch;
        var lastTouch = storageGet('sessionStorage', 'kd_last_touch') || firstTouch;
        return {first: firstTouch, last: lastTouch};
    }

    // Values sent to HubSpot. formulario_origen = where the form was sent (Blog, Inicio, Recursos...).
    function getAttributionValues(formOrigin) {
        var touches = getTouches();
        return {
            utm_source: touches.first.utm_source,
            utm_medium: touches.first.utm_medium,
            utm_campaign: touches.first.utm_campaign,
            utm_term: touches.first.utm_term,
            utm_content: touches.first.utm_content,
            gclid: touches.first.gclid,
            fbclid: touches.first.fbclid,
            msclkid: touches.first.msclkid,
            fuente_lead_original: guessSource(touches.first),
            fuente_lead_ultima: guessSource(touches.last),
            referrer_original: touches.first.referrer,
            landing_page_original: touches.first.landing_page,
            formulario_origen: formOrigin || ''
        };
    }

    function fillHiddenAttributionFields(form) {
        var values = getAttributionValues(form.dataset.formularioOrigen);

        Object.keys(values).forEach(function (name) {
            var input = form.querySelector('input[type="hidden"][name="' + name + '"]');
            if (input && !input.value && values[name]) {
                input.value = values[name];
            }
        });
    }

    function getHubspotUtk() {
        var match = document.cookie.match(/(?:^|; )hubspotutk=([^;]*)/);
        return match ? decodeURIComponent(match[1]) : '';
    }

    // GA4 (via GTM dataLayer): event names in plain Spanish for the client.
    window.dataLayer = window.dataLayer || [];
    var currentClientKey = 'neivor_cliente_actual';

    function track(eventName, data) {
        var touches = getTouches();
        var payload = {
            event: eventName,
            fuente: guessSource(touches.last),
            fuente_original: guessSource(touches.first)
        };
        Object.keys(data || {}).forEach(function (key) {
            payload[key] = data[key];
        });
        // GA4 first: GTM adds internal keys to the payload once it is pushed.
        sendToGa4(eventName, payload);
        window.dataLayer.push(payload);
    }

    // GA4 is loaded with gtag (Rank Math), not by GTM: send the event directly.
    function sendToGa4(eventName, payload) {
        if (typeof window.gtag !== 'function') {
            return;
        }
        var params = {};
        Object.keys(payload).forEach(function (key) {
            if (key !== 'event' && payload[key] !== null && payload[key] !== '') {
                params[key] = payload[key];
            }
        });
        if (params.tipo_visitante) {
            window.gtag('set', 'user_properties', {tipo_visitante: params.tipo_visitante});
        }
        window.gtag('event', eventName, params);
    }

    // Home path = "Inicio"; any other page = its title without the site name.
    function getPageName() {
        if (window.location.pathname === '/' || window.location.pathname === '') {
            return 'Inicio';
        }
        return document.title.split(/\s[-|–]\s/)[0].trim();
    }

    function watchForm(form, formOrigin) {
        form.dataset.formularioOrigen = formOrigin;
        track('formulario_cargado', {formulario_origen: formOrigin});
        form.addEventListener('focusin', function () {
            track('formulario_iniciado', {formulario_origen: formOrigin});
        }, {once: true});
    }

    function formSent(form, startedAt) {
        track('formulario_enviado', {
            formulario_origen: form.dataset.formularioOrigen || '',
            segundos_envio: startedAt ? Math.round((Date.now() - startedAt) / 100) / 10 : null
        });
    }

    function formError(form, message) {
        track('formulario_con_error', {
            formulario_origen: form.dataset.formularioOrigen || '',
            error: message || ''
        });
    }

    function formNotLoaded(formOrigin, message) {
        track('formulario_no_cargo', {formulario_origen: formOrigin, error: message || ''});
    }

    // Current clients: "Iniciar sesión" links (Condominios, Rentas, Preventa) in the header.
    function trackCurrentClients() {
        try {
            if (window.localStorage.getItem(currentClientKey)) {
                window.dataLayer.push({tipo_visitante: 'Cliente actual'});
                if (typeof window.gtag === 'function') {
                    window.gtag('set', 'user_properties', {tipo_visitante: 'Cliente actual'});
                }
            }
        } catch (error) {
            return;
        }
    }

    document.addEventListener('click', function (event) {
        var link = event.target.closest ? event.target.closest('a.track-ga-event') : null;
        if (!link) {
            return;
        }
        try {
            window.localStorage.setItem(currentClientKey, '1');
        } catch (error) {
            // Storage blocked: the event is still sent.
        }
        track('clic_iniciar_sesion', {
            plataforma: (link.dataset.label || link.textContent || '').trim(),
            tipo_visitante: 'Cliente actual'
        });
    });

    captureAttribution();
    trackCurrentClients();

    window.neivorAttribution = {
        fill: fillHiddenAttributionFields,
        getUtk: getHubspotUtk,
        values: getAttributionValues
    };

    window.neivorTracking = {
        push: track,
        pageName: getPageName,
        watchForm: watchForm,
        formSent: formSent,
        formError: formError,
        formNotLoaded: formNotLoaded
    };
})();
