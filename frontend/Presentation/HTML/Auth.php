<?php
$message = '...';
include './header.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eclatère Beauty — Sign In / Register</title>
    <link rel="icon" type="image/png" href="../../Lib/icons/favicon.png" />
    <link rel="stylesheet" href="../CSS/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .auth-container {
            display: none;
            opacity: 0;
            transition: opacity 0.4s ease-in-out;
        }

        .auth-container.active {
            display: block;
            opacity: 1;
        }

        .tab-button {
            flex-grow: 1;
            padding: 1rem 0;
            font-size: 1.125rem;
            font-weight: 700;
            cursor: pointer;
            border: none;
            background-color: transparent;
            color: var(--color-muted);
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .tab-button.active {
            color: var(--color-accent);
            border-bottom-color: var(--color-accent);
        }
    </style>

</head>

<body class="bg-surface text-white min-h-screen flex flex-col font-sans leading-relaxed">

    <div id="messageBox" class="<?php echo empty($message) ? 'hidden' : ''; ?> fixed top-5 left-1/2 -translate-x-1/2 bg-accent text-black p-4 rounded-xl shadow-xl-dark z-50 w-11/12 max-w-md flex items-center justify-between transition duration-300">
        <p id="messageText" class="m-0 font-medium flex-grow pr-4"><?php echo htmlspecialchars($message); ?></p>
        <button onclick="document.getElementById('messageBox').classList.add('hidden');" class="bg-transparent border-none text-black text-xl cursor-pointer p-0 opacity-80 hover:opacity-100 transition duration-300">
            <i class="fa-solid fa-times"></i>
        </button>
    </div>

    <main class="flex-grow flex justify-center items-center py-10">
        <div class="p-5 w-full max-w-xl">
            <div class="bg-card p-10 rounded-xl shadow-xl-dark text-center border border-border-dark">

                <div class="flex border-b border-border-dark mb-8" id="authTabs">
                    <button id="signInTab" class="tab-button active">Sign In</button>
                    <button id="signUpTab" class="tab-button">Register</button>
                </div>
                <div id="signInContainer" class="auth-container active">
                    <h2 class="text-3xl mb-1 font-bold text-transparent bg-clip-text bg-gradient-to-r from-accent to-accent-2">Welcome Back</h2>
                    <p class="text-muted mb-8">Sign in to access your secure account.</p>

                    <form id="loginForm" method="POST" action="#" class="space-y-6">
                        <div class="mb-5 text-left">
                            <label for="login_email" class="mb-2 font-semibold text-muted flex items-center gap-2 text-sm">
                                <i class="fa-solid fa-envelope text-accent"></i> Email Address
                            </label>
                            <input type="email" id="login_email" name="email" placeholder="Enter your email address" required
                                class="w-full p-3 border border-border-dark rounded-lg bg-surface text-white transition duration-300 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30 placeholder-muted" />
                        </div>

                        <div class="mb-5 text-left">
                            <label for="login_password" class="mb-2 font-semibold text-muted flex items-center gap-2 text-sm">
                                <i class="fa-solid fa-lock text-accent"></i> Password
                            </label>
                            <div class="relative flex items-center">
                                <input type="password" id="login_password" name="password" placeholder="Enter your password" required
                                    class="w-full p-3 border border-border-dark rounded-lg bg-surface text-white transition duration-300 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30 pr-12 placeholder-muted" />
                                <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted cursor-pointer transition duration-300 hover:text-accent-2" data-target="login_password" aria-label="Toggle password visibility">
                                    <i class="fa-solid fa-eye" data-state="hidden"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex justify-end -mt-2 mb-5 text-sm">
                            <a href="#" class="text-muted hover:text-accent-2 transition duration-300">Forgot Password?</a>
                        </div>

                        <button type="submit" id="submitBtn" class="p-3 border-none rounded-xl cursor-pointer transition duration-300 font-bold inline-flex items-center justify-center gap-2 w-full mt-6 text-lg text-black bg-gradient-to-br from-accent to-accent-2 hover:opacity-90 hover:shadow-lg hover:shadow-accent-2/20">
                            <i class="fa-solid fa-sign-in-alt"></i> Sign In
                        </button>
                    </form>

                    <div class="mt-8 pt-6 border-t border-border-dark text-sm text-muted">
                        Not registered yet?
                        <a href="LogIn.php" id="switchToSignUpLink" class="text-accent-2 font-bold hover:text-accent transition duration-300">Sign Up here</a>
                    </div>
                </div>
                <div id="signUpContainer" class="auth-container">
                    <h2 class="text-3xl mb-1 font-bold text-transparent bg-clip-text bg-gradient-to-r from-accent to-accent-2">Create Account</h2>
                    <p class="text-muted mb-8">Join our secure, modern platform.</p>

                    <form id="signupForm" action="#" method="POST" class="space-y-6">

                        <div class="mb-5 text-left">
                            <label for="full_name" class="mb-2 font-semibold text-muted flex items-center gap-2 text-sm">
                                <i class="fa-solid fa-user-circle text-accent"></i> Full Name
                            </label>
                            <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required
                                class="w-full p-3 border border-border-dark rounded-lg bg-surface text-white transition duration-300 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30 placeholder-muted">
                        </div>

                        <div class="mb-5 text-left">
                            <label for="signup_email" class="mb-2 font-semibold text-muted flex items-center gap-2 text-sm">
                                <i class="fa-solid fa-envelope text-accent"></i> Email Address
                            </label>
                            <input type="email" id="signup_email" name="email" placeholder="Your best email address" required
                                class="w-full p-3 border border-border-dark rounded-lg bg-surface text-white transition duration-300 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30 placeholder-muted">
                        </div>

                        <div class="mb-5 text-left">
                            <label for="phone" class="mb-2 font-semibold text-muted flex items-center gap-2 text-sm">
                                <i class="fa-solid fa-phone text-accent"></i> Contact Number
                            </label>
                            <input type="phone" id="phone" name="phone" placeholder="Your Phone/Whatsapp #" required
                                class="w-full p-3 border border-border-dark rounded-lg bg-surface text-white transition duration-300 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30 placeholder-muted">
                        </div>

                        <div class="mb-5 text-left">
                            <label for="signup_password" class="mb-2 font-semibold text-muted flex items-center gap-2 text-sm">
                                <i class="fa-solid fa-lock text-accent"></i> Password
                            </label>
                            <div class="relative flex items-center">
                                <input type="password" id="signup_password" name="password" placeholder="Create a strong password" required
                                    class="w-full p-3 border border-border-dark rounded-lg bg-surface text-white transition duration-300 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30 pr-12 placeholder-muted" />
                                <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted cursor-pointer transition duration-300 hover:text-accent-2"
                                    data-target="signup_password" aria-label="Toggle password visibility">
                                    <i class="fa-solid fa-eye" data-state="hidden"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-5 text-left">
                            <label for="confirm_password" class="mb-2 font-semibold text-muted flex items-center gap-2 text-sm">
                                <i class="fa-solid fa-key text-accent"></i> Confirm Password
                            </label>
                            <div class="relative flex items-center">
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required
                                    class="w-full p-3 border border-border-dark rounded-lg bg-surface text-white transition duration-300 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30 pr-12 placeholder-muted" />
                                <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted cursor-pointer transition duration-300 hover:text-accent-2"
                                    data-target="confirm_password" aria-label="Toggle confirm password visibility">
                                    <i class="fa-solid fa-eye" data-state="hidden"></i>
                                </button>
                            </div>
                        </div>


                        <div class="flex items-center justify-start mt-4 text-sm">
                            <input type="checkbox" id="terms" name="terms" required
                                class="flex-shrink-0 mr-2 appearance-none w-4 h-4 border-2 border-accent bg-surface rounded-md cursor-pointer checked:bg-accent checked:border-accent focus:ring-0 focus:ring-offset-0 transition duration-300">
                            <label for="terms" class="inline-block flex-grow m-0 font-normal text-muted overflow-hidden text-ellipsis">
                                I agree to the
                                <a href="#" class="text-accent hover:text-accent-2 font-semibold transition duration-300">Terms of Service</a> and
                                <a href="#" class="text-accent hover:text-accent-2 font-semibold transition duration-300">Privacy Policy</a>
                            </label>
                        </div>

                        <button type="submit" class="p-3 border-none rounded-xl cursor-pointer transition duration-300 font-bold inline-flex items-center justify-center gap-2 w-full mt-6 text-lg text-black
                                       bg-gradient-to-br from-accent to-accent-2 hover:opacity-90 hover:shadow-lg hover:shadow-accent-2/20" name="submit">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i> Register Account
                        </button>
                    </form>

                    <div class="mt-8 pt-6 border-t border-border-dark text-sm text-muted">
                        Already registered?
                        <a href="LogIn.php" id="switchToSignInLink" class="text-accent-2 font-bold hover:text-accent transition duration-300">Sign In here</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="mt-auto py-4 text-center text-xs text-muted">
        <p>© 2025 CupidCover Pakistan — Discreetly secure.</p>
    </footer>


    <script type="module">
        // Import the new toggle logic
        import {
            initAuthToggle
        } from "../JS/authToggle.js";

        // Preserve original imports
        import {
            initEyeButtons
        } from "../JS/eyeButton.js";
        import {
            initLogin
        } from "../JS/login.js";
        import {
            initSignup
        } from "../JS/signup.js";

        document.addEventListener("DOMContentLoaded", () => {
            initEyeButtons();

            // Initialize the new toggle logic
            initAuthToggle();

            // Initialize forms 
            initLogin();
            initSignup();
        });
    </script>
</body>

</html>