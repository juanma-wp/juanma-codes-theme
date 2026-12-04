(function () {
  function sync(btn) {
    var dark = document.documentElement.classList.contains('dark');
    btn.setAttribute('aria-pressed', String(dark));
    btn.setAttribute(
      'aria-label',
      dark ? 'Switch to light theme' : 'Switch to dark theme'
    );
  }

  function refreshJetpackLikes() {
    var master = window.frames['likes-master'];
    var sdText = document.querySelector('.sd-text-color');
    var sdLink = document.querySelector('.sd-link-color');
    if (!master || typeof master.postMessage !== 'function' || !sdText) {
      return;
    }
    var text = getComputedStyle(sdText);
    var link = getComputedStyle(sdLink || sdText);
    master.postMessage(
      JSON.stringify({
        type: 'likesMessage',
        data: {
          event: 'injectStyles',
          textStyles: {
            color: text.color,
            fontFamily: text.fontFamily,
            fontSize: text.fontSize,
            direction: text.direction,
            fontWeight: text.fontWeight,
            fontStyle: text.fontStyle,
            textDecoration: text.textDecoration,
          },
          linkStyles: {
            color: link.color,
            fontFamily: link.fontFamily,
            fontSize: link.fontSize,
            textDecoration: link.textDecoration,
            fontWeight: link.fontWeight,
            fontStyle: link.fontStyle,
          },
        },
      }),
      '*'
    );
    document.querySelectorAll('.jetpack-likes-widget-wrapper').forEach(function (wrap) {
      wrap.querySelectorAll('iframe.post-likes-widget, iframe.jetpack-likes-widget').forEach(function (frame) {
        frame.remove();
      });
      wrap.classList.remove('jetpack-likes-widget-loaded', 'jetpack-likes-widget-loading');
      wrap.classList.add('jetpack-likes-widget-unloaded');
      var placeholder = wrap.querySelector('.likes-widget-placeholder');
      if (placeholder) {
        placeholder.style.display = '';
      }
    });
    window.dispatchEvent(new Event('scroll', { bubbles: true }));
  }

  document.querySelectorAll('.themetoggle').forEach(function (btn) {
    sync(btn);
    btn.addEventListener('click', function () {
      var dark = document.documentElement.classList.toggle('dark');
      try {
        localStorage.setItem('theme', dark ? 'dark' : 'light');
      } catch (e) {}
      var tc = document.querySelector('meta[name="theme-color"]');
      if (tc) tc.setAttribute('content', dark ? '#141414' : '#FFFDF5');
      sync(btn);
      refreshJetpackLikes();
    });
  });
})();
