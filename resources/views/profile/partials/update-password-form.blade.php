<section>
    <header>
        <h2 class="text-md font-medium text-dark">
            {{ __('general.Update_Password') }}
        </h2>

        <p class="mt-1 mb-3 text-sm text-dark">
            {{ __('general.Update_Password_Text') }}
        </p>
    </header>

    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <!-- <x-input-label for="update_password_current_password" :value="__('general.Current_Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" /> -->
            <label class="input-group-text text-success" for="update_password_current_password">{{ __('general.Current_Password') }}</label>
            <input type="password" name="current_password" id="update_password_current_password" class="form-control" required>
            <x-input-error :messages="$errors->update_password_current_password->get('current_password')" class="mt-2" />
        </div>

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <!-- <x-input-label for="update_password_password" :value="__('general.New_Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" /> -->
            <label class="input-group-text text-success" for="update_password_password">{{ __('general.New_Password') }}</label>
            <input type="password" name="password" id="update_password_password" class="form-control" aria-label="update_password_password" required placeholder="min. 6, max. 20">
            <x-input-error :messages="$errors->update_password_password->get('password')" class="mt-2" />
        </div>

        <div class="input-group mb-3 shadow p-2 bg-body-tertiary rounded">
            <!-- <x-input-label for="update_password_password_confirmation" :value="__('general.Confirm_Password')" />
            <x-text-input type="password" id="update_password_password_confirmation" name="password_confirmation" class="mt-1 block w-full" autocomplete="new-password" /> -->
            <label class="input-group-text text-success" for="update_password_password_confirmation">{{ __('general.Confirm_Password') }}</label>
            <input type="password" name="password_confirmation" id="update_password_password_confirmation" class="form-control" aria-label="update_password_password_confirmation" required>
            <x-input-error :messages="$errors->update_password_password_confirmation->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <!-- <x-primary-button>{{ __('general.Save') }}</x-primary-button> -->
            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Save') }}">

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('general.Saved') }}</p>
            @endif
        </div>
    </form>
</section>
