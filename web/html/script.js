// Small UI helper: show a toast when ?success=1 is present
(function(){
  function showToast(text, type = 'success', timeout = 3500) {
    var toastRoot = document.getElementById('toast');
    if (!toastRoot) return;
    var msg = document.createElement('div');
    msg.className = 'message ' + type;
    msg.textContent = text;
    toastRoot.appendChild(msg);
    // show
    requestAnimationFrame(function(){ msg.classList.add('show'); });
    // hide after timeout
    setTimeout(function(){
      msg.classList.remove('show');
      setTimeout(function(){ toastRoot.removeChild(msg); }, 300);
    }, timeout);
  }

  // show success after submitting form
  if (typeof window !== 'undefined') {
    var params = new URLSearchParams(window.location.search);
    if (params.get('success') === '1') {
      showToast('Thanks — your entry was added!', 'success', 4000);
      // remove param from URL to avoid re-show on reload
      if (window.history && window.history.replaceState) {
        var clean = window.location.pathname + window.location.hash;
        window.history.replaceState({}, document.title, clean);
      }
    }
  }
})();
