import { useEffect, useState } from 'react';
import Checkbox from '@/Components/Checkbox';
import GuestLayout from '@/Layouts/GuestLayout';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Login({ status, canResetPassword }) {
    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const [showPassword, setShowPassword] = useState(false);

    useEffect(() => {
        return () => {
            reset('password');
        };
    }, []);

    const submit = (e) => {
        e.preventDefault();
        post(route('login'));
    };

    return (
        <GuestLayout>
            <Head title="Iniciar sesión" />

            {status && (
                <div className="mb-4 rounded-lg bg-green-50 p-3 text-sm font-medium text-black ring-1 ring-green-600/10">
                    {status}
                </div>
            )}

            <div className="text-center">
                <h1 className="text-2xl font-semibold tracking-tight text-black">Bienvenido de nuevo</h1>
                <p className="mt-1 text-sm text-black">Ingresa tus credenciales para continuar</p>
            </div>

            <form onSubmit={submit} className="mt-6 space-y-5">
                <div>
                    <InputLabel htmlFor="email" value="Correo electrónico" />
                    <div className="relative mt-1">
                        <span className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            {/* Icono de sobre */}
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="h-5 w-5">
                                <path d="M1.5 6.75A2.25 2.25 0 0 1 3.75 4.5h16.5A2.25 2.25 0 0 1 22.5 6.75v10.5A2.25 2.25 0 0 1 20.25 19.5H3.75A2.25 2.25 0 0 1 1.5 17.25V6.75Zm2.486-.75a.75.75 0 0 0-.486.174l7.5 6.375a.75.75 0 0 0 .98 0l7.5-6.375a.75.75 0 0 0-.486-.174H3.986Zm17.264 2.289-6.94 5.898a2.25 2.25 0 0 1-2.92 0L2.45 8.289v8.962c0 .414.336.75.75.75h16.5c.414 0 .75-.336.75-.75V8.289Z" />
                            </svg>
                        </span>
                        <TextInput
                            id="email"
                            type="email"
                            name="email"
                            value={data.email}
                            className="block w-full pl-10 pr-3 py-2"
                            autoComplete="username"
                            isFocused={true}
                            onChange={(e) => setData('email', e.target.value)}
                            placeholder="tu@correo.com"
                            required
                        />
                    </div>
                    <InputError message={errors.email} className="mt-2" />
                </div>

                <div>
                    <div className="flex items-center justify-between">
                        <InputLabel htmlFor="password" value="Contraseña" />
                        {canResetPassword && (
                            <Link
                                href={route('password.request')}
                                className="text-xs font-medium text-black hover:opacity-80"
                            >
                                ¿Olvidaste tu contraseña?
                            </Link>
                        )}
                    </div>
                    <div className="relative mt-1">
                        <span className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            {/* Icono de candado */}
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="h-5 w-5">
                                <path fillRule="evenodd" d="M12 1.5A5.25 5.25 0 0 0 6.75 6.75V9A2.25 2.25 0 0 0 4.5 11.25v6A2.25 2.25 0 0 0 6.75 19.5h10.5A2.25 2.25 0 0 0 19.5 17.25v-6A2.25 2.25 0 0 0 17.25 9V6.75A5.25 5.25 0 0 0 12 1.5Zm-3.75 8.25V6.75a3.75 3.75 0 1 1 7.5 0V9h-7.5Zm3.75 3.75a1.5 1.5 0 0 0-1.5 1.5v1.5a1.5 1.5 0 1 0 3 0v-1.5a1.5 1.5 0 0 0-1.5-1.5Z" clipRule="evenodd" />
                            </svg>
                        </span>
                        <TextInput
                            id="password"
                            type={showPassword ? 'text' : 'password'}
                            name="password"
                            value={data.password}
                            className="block w-full pl-10 pr-10 py-2"
                            autoComplete="current-password"
                            onChange={(e) => setData('password', e.target.value)}
                            placeholder="••••••••"
                            required
                        />
                        <button
                            type="button"
                            onClick={() => setShowPassword((s) => !s)}
                            className="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-600 hover:text-black"
                            aria-label={showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'}
                        >
                            {showPassword ? (
                                // Icono ojo tachado
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" className="h-5 w-5">
                                    <path fillRule="evenodd" d="M3.53 2.47a.75.75 0 0 0-1.06 1.06l2.414 2.415A11.71 11.71 0 0 0 1.72 11.53a.75.75 0 0 0 0 .94 11.25 11.25 0 0 0 6.35 4.61l-2.6 2.6a.75.75 0 1 0 1.06 1.06l16.5-16.5a.75.75 0 1 0-1.06-1.06L3.53 2.47Zm4.182 6.302 1.142 1.142a3.75 3.75 0 0 0 5.226 5.226l1.142 1.142A9.72 9.72 0 0 1 12 17.25c-3.834 0-6.96-2.374-8.77-4.78a10.25 10.25 0 0 1 4.482-3.698ZM12 6.75c.834 0 1.614.187 2.318.52l-1.18 1.179A3.75 3.75 0 0 0 8.55 13.037l-1.18 1.18A6.73 6.73 0 0 1 5.25 12c1.81-2.406 4.936-4.75 8.75-4.75Z" clipRule="evenodd" />
                                </svg>
                            ) : (
                                // Icono ojo
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="h-5 w-5">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.644C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            )}
                        </button>
                    </div>
                    <InputError message={errors.password} className="mt-2" />
                </div>

                <div className="flex items-center justify-between">
                    <label className="inline-flex items-center">
                        <Checkbox
                            name="remember"
                            checked={data.remember}
                            onChange={(e) => setData('remember', e.target.checked)}
                        />
                        <span className="ms-2 text-sm text-black">Recordarme</span>
                    </label>
                </div>

                <PrimaryButton
                    className="w-full justify-center"
                    disabled={processing}
                >
                    {processing ? 'Ingresando…' : 'Iniciar sesión'}
                </PrimaryButton>

                <p className="text-center text-sm text-black">
                    ¿No tienes una cuenta?{' '}
                    <Link href={route('register')} className="font-medium text-black hover:opacity-80">
                        Regístrate
                    </Link>
                </p>
            </form>
        </GuestLayout>
    );
}
