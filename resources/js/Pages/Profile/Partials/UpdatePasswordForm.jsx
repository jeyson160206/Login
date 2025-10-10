// ...existing code...
import { useRef, useState } from 'react';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { useForm } from '@inertiajs/react';
import { Transition } from '@headlessui/react';

export default function UpdatePasswordForm({ className = '' }) {
    const passwordInput = useRef();
    const currentPasswordInput = useRef();

    const { data, setData, errors, put, reset, processing, recentlySuccessful } = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const [showPassword, setShowPassword] = useState(false);
    const [strength, setStrength] = useState(0);

    const calculateStrength = (pwd) => {
        let score = 0;
        if (pwd.length >= 8) score += 1;
        if (/[A-Z]/.test(pwd)) score += 1;
        if (/[0-9]/.test(pwd)) score += 1;
        if (/[^A-Za-z0-9]/.test(pwd)) score += 1;
        setStrength(score);
    };

    const updatePassword = (e) => {
        e.preventDefault();

        put(route('password.update'), {
            preserveScroll: true,
            onSuccess: () => reset(),
            onError: (errors) => {
                if (errors.password) {
                    reset('password', 'password_confirmation');
                    passwordInput.current.focus();
                }

                if (errors.current_password) {
                    reset('current_password');
                    currentPasswordInput.current.focus();
                }
            },
        });
    };

    return (
        <section className={`${className} bg-white dark:bg-slate-800 rounded-lg shadow-sm p-6`}>
            <header className="mb-4">
                <h2 className="text-lg font-semibold text-slate-800 dark:text-slate-100">Actualizar contraseña</h2>
                <p className="text-sm text-slate-500 dark:text-slate-300">Asegura tu cuenta con una contraseña larga y única.</p>
            </header>

            <form onSubmit={updatePassword} className="space-y-4">
                <div>
                    <InputLabel htmlFor="current_password" value="Contraseña actual" />

                    <TextInput
                        id="current_password"
                        ref={currentPasswordInput}
                        value={data.current_password}
                        onChange={(e) => setData('current_password', e.target.value)}
                        type="password"
                        className="mt-1 block w-full"
                        autoComplete="current-password"
                    />

                    <InputError message={errors.current_password} className="mt-2" />
                </div>

                <div>
                    <div className="flex items-center justify-between">
                        <InputLabel htmlFor="password" value="Nueva contraseña" />
                        <button
                            type="button"
                            onClick={() => setShowPassword((s) => !s)}
                            className="text-sm text-slate-500 hover:text-slate-700"
                        >
                            {showPassword ? 'Ocultar' : 'Mostrar'}
                        </button>
                    </div>

                    <TextInput
                        id="password"
                        ref={passwordInput}
                        value={data.password}
                        onChange={(e) => {
                            setData('password', e.target.value);
                            calculateStrength(e.target.value);
                        }}
                        type={showPassword ? 'text' : 'password'}
                        className="mt-1 block w-full"
                        autoComplete="new-password"
                    />

                    <div className="mt-2 flex items-center gap-2">
                        <div className="w-36 h-2 bg-slate-100 rounded overflow-hidden">
                            <div
                                className={`h-full rounded bg-gradient-to-r ${strength >= 3 ? 'from-green-400 to-green-600' : strength === 2 ? 'from-yellow-300 to-amber-400' : 'from-rose-300 to-rose-500'}`}
                                style={{ width: `${(strength / 4) * 100}%` }}
                            />
                        </div>
                        <span className="text-sm text-slate-500">
                            {strength >= 3 ? 'Fuerte' : strength === 2 ? 'Media' : 'Débil'}
                        </span>
                    </div>

                    <InputError message={errors.password} className="mt-2" />
                </div>

                <div>
                    <InputLabel htmlFor="password_confirmation" value="Confirmar contraseña" />

                    <TextInput
                        id="password_confirmation"
                        value={data.password_confirmation}
                        onChange={(e) => setData('password_confirmation', e.target.value)}
                        type={showPassword ? 'text' : 'password'}
                        className="mt-1 block w-full"
                        autoComplete="new-password"
                    />

                    <InputError message={errors.password_confirmation} className="mt-2" />
                </div>

                <div className="flex items-center gap-4">
                    <PrimaryButton disabled={processing}>{processing ? 'Guardando...' : 'Guardar'}</PrimaryButton>

                    <Transition
                        show={recentlySuccessful}
                        enter="transition duration-300"
                        enterFrom="opacity-0 translate-y-1"
                        enterTo="opacity-100 translate-y-0"
                        leave="transition duration-150"
                        leaveTo="opacity-0"
                    >
                        <p className="text-sm text-green-600">Guardado.</p>
                    </Transition>
                </div>
            </form>
        </section>
    );
}
