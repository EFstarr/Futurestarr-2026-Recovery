// resources/js/app-v2/modules/search-suggest.js
function csrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}
export function initSearchSuggest() {
  const $ = window.jQuery || window.$;
  if (!$) return;

  const $input = $('#search');
  const $results = $('.search-results');
  const url = $input.data('url'); // add data-url in Blade: data-url="{{ route('search') }}"
  if (!$input.length || !$results.length || !url) return;

  let t;
  $(window).on('load', () => $results.hide());

  $input.on('keyup', function () {
    const q = $(this).val();
    $results.show().css({ opacity: 1 });

    clearTimeout(t);
    t = setTimeout(() => {
      if (!q) {
        $results.hide().html('');
        return;
      }

      $.ajax({
        type: 'POST',
        url,
        data: { search: q, _token: csrfToken() },
      }).done((data) => {
        if (!data) {
          $results.hide().html('');
          return;
        }
        $results
          .show()
          .html(
            `<li class="search-results-heading">Talents <span class="search-result-counts">(${data.talentCount || 0})</span></li>` +
              (data.talents || '') +
              `<li class="search-results-heading Categories">Categories <span class="search-result-counts">(${data.categoriescount || 0})</span></li>` +
              (data.categories || '')
          );
      });
    }, 150);
  });
}
export default initSearchSuggest;

