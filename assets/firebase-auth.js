document.addEventListener("DOMContentLoaded", function () {
    const containers = document.querySelectorAll(".firebase-wp-login-container");
    if (containers.length === 0) return;

    if (!firebaseWpLoginData.api_key || !firebaseWpLoginData.auth_domain || !firebaseWpLoginData.project_id) {
        console.warn("Firebase WP Login is not fully configured.");
        return;
    }

    // Initialize Firebase
    const firebaseConfig = {
        apiKey: firebaseWpLoginData.api_key,
        authDomain: firebaseWpLoginData.auth_domain,
        projectId: firebaseWpLoginData.project_id,
        appId: firebaseWpLoginData.app_id
    };

    if (!firebase.apps.length) {
        firebase.initializeApp(firebaseConfig);
    }

    const auth = firebase.auth();

    // Display loading state during redirect operations
    function showLoading() {
        containers.forEach(container => {
            container.style.opacity = '0.5';
            container.style.pointerEvents = 'none';
        });
    }

    function hideLoading() {
        containers.forEach(container => {
            container.style.opacity = '1';
            container.style.pointerEvents = 'auto';
        });
    }

    // Sign in logic
    function signInWithProvider(provider) {
        showLoading();
        auth.signInWithPopup(provider)
            .then((result) => {
                return result.user.getIdToken();
            })
            .then((token) => {
                fetchWpLogin(token);
            })
            .catch((error) => {
                console.error("Firebase Login Error:", error);
                if (error.code !== 'auth/popup-closed-by-user' && error.code !== 'auth/cancelled-popup-request') {
                    alert("Login failed: " + error.message);
                }
                hideLoading();
            });
    }

    // Send token to WP
    function fetchWpLogin(token) {
        let isWc = document.querySelector('form.checkout') || document.querySelector('form.woocommerce-form-login') ? '1' : '0';

        let redirectInput = document.querySelector('input[name="redirect_to"]');
        let redirectTo = redirectInput ? redirectInput.value : '';

        jQuery.ajax({
            url: firebaseWpLoginData.ajax_url,
            type: 'POST',
            data: {
                action: 'firebase_verify_token',
                nonce: firebaseWpLoginData.nonce,
                token: token,
                is_wc: isWc,
                redirect_to: redirectTo
            },
            success: function (response) {
                if (response.success) {
                    if (response.data.reload) {
                        window.location.reload();
                    } else if (response.data.redirect) {
                        window.location.href = response.data.redirect;
                    }
                } else {
                    alert("Login failed: " + (response.data.message || 'Unknown error.'));
                    hideLoading();
                }
            },
            error: function () {
                alert("Login failed to communicate with server.");
                hideLoading();
            }
        });
    }

    // Render Buttons
    containers.forEach(container => {
        if (container.dataset.firebaseInitialized) return;

        const googleButton = document.createElement("button");
        googleButton.type = "button";
        googleButton.className = "firebase-login-btn google-login-btn";
        googleButton.innerHTML = "<span>Sign in with Google</span>";
        googleButton.onclick = () => signInWithProvider(new firebase.auth.GoogleAuthProvider());

        container.appendChild(googleButton);
        container.insertAdjacentHTML('beforeend', '<div class="firebase-wp-login-divider"><span>or</span></div>');

        container.dataset.firebaseInitialized = 'true';
    });
});
