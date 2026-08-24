import AjaxRequest from '@typo3/core/ajax/ajax-request.js';

document.addEventListener('typo3-backend-formengine-suggest-select', async (event) => {
  const item = event.detail;

  // Nur eingreifen, wenn es sich um den "Neuanlage"-Eintrag handelt
  if (item.table === 'tx_news_domain_model_tag' && item.uid === 'CREATE_NEW') {
    // Standard-FormEngine-Zuweisung pausieren/abbrechen
    event.preventDefault();

    // Ziel-PID aus dem FormEngine-Kontext oder Konfiguration ermitteln
    const currentPid = document.querySelector('[data-formengine-input-name*="[pid]"]')?.value || 0;

    const response = await new AjaxRequest(TYPO3.settings.ajaxUrls.news_tagsuggest_create)
      .post({
        title: item.label,
        pid: currentPid,
      });

    const result = await response.resolve();

    if (result.success) {
      // Echte UID und Label an den FormEngine-Container übergeben
      event.target.dispatchEvent(new CustomEvent('typo3-backend-formengine-suggest-insert', {
        detail: {
          table: 'tx_news_domain_model_tag',
          uid: result.uid,
          label: result.title,
        },
        bubbles: true,
      }));
    }
  }
});
