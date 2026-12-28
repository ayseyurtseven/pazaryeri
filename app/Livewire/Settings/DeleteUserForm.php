<?php

namespace App\Livewire\Settings;

use App\Concerns\PasswordValidationRules;
use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DeleteUserForm extends Component
{
    use PasswordValidationRules;

    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => $this->currentPasswordRules(),
        ]);

        // Sipariş ve mağaza kayıtları muhasebe için korunur; bunlar varken hesap silinemez.
        if (Auth::user()->orders()->exists() || Auth::user()->seller()->exists()) {
            $this->addError('password', 'Siparişi veya mağazası olan hesaplar silinemez. Lütfen destek ile iletişime geç.');

            return;
        }

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}
