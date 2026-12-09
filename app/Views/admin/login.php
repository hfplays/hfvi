<?= view('partials/header') ?>

<!-- Guaranteed Stylesheet Link for Admin Design System -->
<link rel="stylesheet" href="/css/admin.css?v=20261206-vice-city-colors">

<div class="admin-auth-wrapper">
  <div class="admin-auth-card">
    <div class="admin-auth-header">
      <div class="admin-auth-badge">
        <i class="fa-solid fa-shield-halved"></i>
        <span>Restricted Area</span>
      </div>
      <h1 class="admin-auth-title">Admin Login</h1>
      <p class="admin-auth-desc">Restricted to HF VI administrators. Sign in with your existing admin credentials; public registration is not available.</p>
    </div>

    <!-- Alert Banner Container for Live Status & Server Feedback -->
    <div id="authAlertArea">
      <?php if (isset($required) && $required === '1'): ?>
        <div class="auth-notice info" role="alert">
          <i class="fa-solid fa-lock"></i>
          <div>
            <strong>Authentication Required</strong>
            <div>Please sign in with an administrator account to access this panel.</div>
          </div>
        </div>
      <?php endif; ?>

      <?php if (! empty($error)): ?>
        <div class="auth-notice danger" role="alert">
          <i class="fa-solid fa-triangle-exclamation"></i>
          <div>
            <strong>Sign In Failed</strong>
            <div><?= esc($error) ?></div>
          </div>
        </div>
      <?php endif; ?>

      <?php if (isset($loggedOut) && $loggedOut === '1'): ?>
        <div class="auth-notice success" role="status">
          <i class="fa-solid fa-circle-check"></i>
          <div>
            <strong>Signed Out Successfully</strong>
            <div>Your administrative session has been closed securely.</div>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <form action="/admin/login" method="POST" class="admin-auth-form" id="adminLoginForm" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="returnTo" id="adminReturnTo" value="<?= esc($returnTo ?? '/admin') ?>">

      <div class="auth-input-group">
        <label for="adminUsername">Username or Admin Email</label>
        <div class="auth-input-wrapper">
          <i class="fa-solid fa-user auth-input-icon" aria-hidden="true"></i>
          <input
            type="text"
            id="adminUsername"
            name="username"
            class="auth-input"
            placeholder="e.g. admin or contact@hfplays.com"
            required
            autofocus
            autocomplete="username"
            value="<?= esc($prevUsername ?? '') ?>"
            aria-describedby="authAlertArea"
          >
        </div>
      </div>

      <div class="auth-input-group">
        <label for="adminPassword">Password</label>
        <div class="auth-input-wrapper">
          <i class="fa-solid fa-lock auth-input-icon" aria-hidden="true"></i>
          <input
            type="password"
            id="adminPassword"
            name="password"
            class="auth-input"
            placeholder="••••••••••••"
            required
            autocomplete="current-password"
          >
          <button type="button" class="btn-toggle-pwd" id="togglePasswordBtn" aria-label="Show or hide password" title="Toggle password visibility">
            <i class="fa-solid fa-eye" id="togglePasswordIcon"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-auth-submit" id="loginSubmitBtn">
        <i class="fa-solid fa-right-to-bracket" id="loginBtnIcon"></i>
        <span id="loginBtnText">Sign In to Dashboard</span>
      </button>
    </form>

    <div class="admin-auth-footer">
      <a href="/" class="auth-back-link">
        <i class="fa-solid fa-arrow-left"></i> Return to Main Website
      </a>
    </div>
  </div>
</div>

<script>
  (() => {
    const form = document.getElementById('adminLoginForm');
    const userInput = document.getElementById('adminUsername');
    const pwdInput = document.getElementById('adminPassword');
    const returnToInput = document.getElementById('adminReturnTo');
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const toggleIcon = document.getElementById('togglePasswordIcon');
    const submitBtn = document.getElementById('loginSubmitBtn');
    const submitIcon = document.getElementById('loginBtnIcon');
    const submitText = document.getElementById('loginBtnText');
    const alertArea = document.getElementById('authAlertArea');

    const currentUrl = new URL(window.location.href);
    if (currentUrl.searchParams.has('auth_token')) {
      currentUrl.searchParams.delete('auth_token');
      window.history.replaceState({}, document.title, `${currentUrl.pathname}${currentUrl.search}${currentUrl.hash}`);
    }

    if (toggleBtn && pwdInput && toggleIcon) {
      toggleBtn.addEventListener('click', (e) => {
        e.preventDefault();
        const isPassword = pwdInput.type === 'password';
        pwdInput.type = isPassword ? 'text' : 'password';
        toggleIcon.className = isPassword ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
        pwdInput.focus();
      });
    }

    function showAlert(type, title, message) {
      if (!alertArea) return;
      const icons = {
        danger: 'fa-solid fa-triangle-exclamation',
        success: 'fa-solid fa-circle-check',
        info: 'fa-solid fa-shield-halved'
      };
      const iconClass = icons[type] || icons.info;
      alertArea.innerHTML = `
        <div class="auth-notice ${type}" role="alert">
          <i class="${iconClass}"></i>
          <div>
            <strong>${escapeHtml(title)}</strong>
            <div>${escapeHtml(message)}</div>
          </div>
        </div>
      `;
    }

    function clearAlert() {
      if (alertArea) alertArea.innerHTML = '';
    }

    function escapeHtml(str) {
      if (!str) return '';
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function getCsrfHeaderAndToken() {
      const metaToken = document.querySelector('meta[name="csrf-token"]');
      const metaHeader = document.querySelector('meta[name="csrf-header"]');
      const hiddenInput = form?.querySelector('input[type="hidden"][name^="csrf_"]');
      return {
        headerName: metaHeader?.getAttribute('content') || 'X-CSRF-TOKEN',
        token: metaToken?.getAttribute('content') || hiddenInput?.value || ''
      };
    }

    function updateCsrfToken(nextToken) {
      if (!nextToken) return;
      const metaToken = document.querySelector('meta[name="csrf-token"]');
      if (metaToken) metaToken.setAttribute('content', nextToken);
      const hiddenInput = form?.querySelector('input[type="hidden"][name^="csrf_"]');
      if (hiddenInput) hiddenInput.value = nextToken;
    }

    userInput?.addEventListener('input', () => {
      const dangerAlert = alertArea?.querySelector('.auth-notice.danger');
      if (dangerAlert) clearAlert();
    });
    pwdInput?.addEventListener('input', () => {
      const dangerAlert = alertArea?.querySelector('.auth-notice.danger');
      if (dangerAlert) clearAlert();
    });

    if (form && submitBtn) {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const username = (userInput?.value || '').trim();
        const password = pwdInput?.value || '';
        const returnTo = returnToInput?.value || '/admin';

        if (!username || !password) {
          showAlert('danger', 'Incomplete Form', 'Please fill in all required fields.');
          if (!username) userInput?.focus();
          else pwdInput?.focus();
          return;
        }

        submitBtn.disabled = true;
        if (submitIcon) submitIcon.className = 'fa-solid fa-spinner fa-spin';
        if (submitText) submitText.textContent = 'Verifying credentials...';

        try {
          const { headerName, token } = getCsrfHeaderAndToken();
          const bodyParams = new URLSearchParams({
            username: username,
            password: password,
            returnTo: returnTo
          });

          const headers = {
            'Accept': 'application/json',
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
          };
          if (token) {
            headers[headerName] = token;
          }

          const response = await fetch('/admin/login', {
            method: 'POST',
            credentials: 'include',
            headers,
            body: bodyParams.toString()
          });

          let data;
          try {
            data = await response.json();
          } catch {
            data = null;
          }

          if (data?.csrfToken) {
            updateCsrfToken(data.csrfToken);
          }

          if (response.ok && data?.success) {
            showAlert('success', 'Sign In Successful', data.message || 'Login successful. Redirecting to admin dashboard...');
            if (submitIcon) submitIcon.className = 'fa-solid fa-check';
            if (submitText) submitText.textContent = 'Success! Redirecting...';

            setTimeout(() => {
              window.location.href = data.redirectUrl || '/admin';
            }, 350);
            return;
          }

          submitBtn.disabled = false;
          if (submitIcon) submitIcon.className = 'fa-solid fa-right-to-bracket';
          if (submitText) submitText.textContent = 'Sign In to Dashboard';

          if (response.status === 400) {
            showAlert('danger', 'Validation Error', data?.error || 'Please fill in all required fields.');
            userInput?.focus();
          } else if (response.status === 401) {
            showAlert('danger', 'Invalid Credentials', data?.error || 'Invalid username, email, or password. Please verify your credentials.');
            if (pwdInput) {
              pwdInput.value = '';
              pwdInput.focus();
            }
          } else if (response.status === 403) {
            showAlert('danger', 'Access Denied', data?.error || 'Your account does not have administrative privileges.');
          } else if (response.status >= 500) {
            showAlert('danger', 'Server Error', 'The authentication service is currently unavailable. Please try again shortly.');
          } else {
            showAlert('danger', 'Authentication Failed', data?.error || 'An error occurred while signing in. Please try again.');
          }
        } catch (networkError) {
          console.error('[HF VI Auth Error]', networkError);
          submitBtn.disabled = false;
          if (submitIcon) submitIcon.className = 'fa-solid fa-right-to-bracket';
          if (submitText) submitText.textContent = 'Sign In to Dashboard';
          showAlert('danger', 'Network Error', 'Unable to connect to the server. Please check your internet connection.');
        }
      });
    }
  })();
</script>

<?= view('partials/footer') ?>
