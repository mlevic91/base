<template>
    <div>
        <button @click="handleGoogleLogin">Login with Google</button>
    </div>
</template>

<script>
import { gapi } from 'gapi-script';

export default {
    name: 'GoogleLogin',
    methods: {
        handleGoogleLogin() {
            gapi.load('auth2', () => {
                const auth2 = gapi.auth2.init({
                    client_id: 'your-google-client-id.apps.googleusercontent.com',
                });

                auth2.signIn().then(googleUser => {
                    const idToken = googleUser.getAuthResponse().id_token;

                    // Send the token to the backend
                    fetch('http://localhost:8000/auth/google/callback', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ token: idToken }),
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Login successful!');
                        } else {
                            alert('Login failed!');
                        }
                    });
                });
            });
        },
    },
};
</script>