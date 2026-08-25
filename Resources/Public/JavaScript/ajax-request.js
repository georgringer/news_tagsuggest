import AjaxRequest from '@typo3/core/ajax/ajax-request.js';
import FormEngine from '@typo3/backend/form-engine.js';

/**
 * Turns a click on the synthetic "create new tag" suggest entry (injected by
 * GeorgRinger\NewsTagsuggest\Backend\Wizard\SuggestWizardReceiver) into an
 * immediate tag creation via AJAX, instead of TYPO3's default behaviour of
 * inserting the placeholder value into the group field (which previously
 * required a second click after saving to resolve into a real record).
 *
 * TYPO3's core suggest widget dispatches "typo3:formengine:suggest-item-chosen"
 * directly on the (non-bubbling!) result-container custom element - see
 * @typo3/backend/form-engine-suggest.js. We therefore have to listen during
 * the capture phase on `document` to reliably observe it for every group
 * field on the page, and stop propagation before TYPO3's own listener (bound
 * on the result-container itself, during the bubble/target phase) runs -
 * otherwise both the placeholder AND the real tag would be inserted.
 */
const TAG_TABLE = 'tx_news_domain_model_tag';
const PLACEHOLDER_UID_PREFIX = '9999999999999';

document.addEventListener('typo3:formengine:suggest-item-chosen', async (event) => {
  const item = event.detail.element;

  if (item.table !== TAG_TABLE || !String(item.uid).startsWith(PLACEHOLDER_UID_PREFIX)) {
    // Not our synthetic "create new" row (see SuggestRegistryRepository::ID_PREFIX)
    // - let TYPO3's default handling run for regular, already existing tags.
    return;
  }

  // Prevent TYPO3's own (bubble-phase) listener from inserting the placeholder value.
  event.stopImmediatePropagation();

  const suggestContainer = item.closest('.t3-form-suggest-container');
  const suggestInput = suggestContainer?.querySelector('.t3-form-suggest');
  const fieldName = suggestInput?.dataset.field;

  if (!fieldName) {
    return;
  }

  const newsFieldMatch = fieldName.match(/data\[tx_news_domain_model_news]\[([^\]]+)]/);
  const newsUid = newsFieldMatch ? newsFieldMatch[1] : 0;
  const pidField = document.querySelector(`[name="data[tx_news_domain_model_news][${newsUid}][pid]"]`);
  const newsPid = pidField ? pidField.value : 0;

  const response = await new AjaxRequest(TYPO3.settings.ajaxUrls.news_tagsuggest_create).post({
    // Only the placeholder uid is sent - the server resolves the actual typed
    // value from SuggestRegistryRepository. item.label is the full "Tag not
    // found, click here to create" phrase, NOT the tag title, and must never
    // be sent as such.
    placeholderUid: String(item.uid),
    newsUid,
    newsPid,
  });
  const result = await response.resolve();

  if (!result.success) {
    return;
  }

  FormEngine.setSelectOptionFromExternalSource(
    fieldName,
    result.table + '_' + result.uid,
    result.title,
    result.title
  );
  FormEngine.markFieldAsChanged(document.querySelector(`input[name="${fieldName}"]`));

  suggestContainer.querySelector('typo3-backend-formengine-suggest-result-container').hidden = true;
  if (suggestInput) {
    suggestInput.value = '';
  }
}, true);
