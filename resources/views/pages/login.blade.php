<?php

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Login - E-Library')] class extends Component
{
    public string $email = '';
    public string $password = '';
    public string $message = '';
    public string $messageClass = '';

    public function handleLogin(): void
    {
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate();
            $this->message = 'Login successful! Redirecting...';
            $this->messageClass = 'alert-success';
            $this->redirect('/books', navigate: true);
            return;
        }

        $this->message = 'Invalid email or password';
        $this->messageClass = 'alert-error';
    }
};
?>

<div>

    <div class="login-container">
        <div class="login-box">
            <h2>Login</h2>

            <form wire:submit.prevent="handleLogin">
                <input
                    type="email"
                    wire:model="email"
                    placeholder="Email"
                    required
                >

                <input
                    type="password"
                    wire:model="password"
                    placeholder="Password"
                    required
                >

                <button type="submit">Login</button>
            </form>

            <div style="margin-top: 16px; font-size: 0.9rem; color: #555;">
                <p><strong>Admin</strong>: admin@library.com / password</p>
                <p><strong>Viewer</strong>: viewer@library.com / password</p>
            </div>

            @if($message)
                <p id="loginMessage" class="{{ $messageClass }}">{{ $message }}</p>
            @endif
        </div>
    </div>
</div>
