import { useState, useRef } from 'react';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Link, useForm, usePage } from '@inertiajs/react';
import { Transition } from '@headlessui/react';

export default function UpdateProfileInformation({ mustVerifyEmail, status, className = '' }) {
    const user = usePage().props.auth.user;

    const logoInputRef = useRef();
    const [logoPreview, setLogoPreview] = useState(user.store_logo_url || null);

    const { data, setData, patch, errors, processing, recentlySuccessful } = useForm({
        name: user.name,
        email: user.email,
        // NUEVOS CAMPOS de tienda
        store_name: user.store_name || '',
        phone: user.phone || '',
        address: user.address || '',
        currency: user.currency || 'USD',
        timezone: user.timezone || Intl.DateTimeFormat().resolvedOptions().timeZone,
        enable_online_sales: user.enable_online_sales || false,
        store_logo: null,
    });

    const [editing, setEditing] = useState(false);

    const triggerLogoSelect = () => logoInputRef.current && logoInputRef.current.click();

    const handleLogoChange = (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file) return;
        setData('store_logo', file);
        setLogoPreview(URL.createObjectURL(file));
    };

    const submit = (e) => {
        e.preventDefault();
        // patch enviará todos los campos al endpoint 'profile.update'
        patch(route('profile.update'));
    };

    return (
        <section className={`${className} bg-white dark:bg-slate-800 rounded-lg shadow-sm p-6`}>
            <header className="flex items-center gap-4">
                <div className="w-14 h-14 rounded-full bg-gradient-to-tr from-orange-400 to-pink-500 flex items-center justify-center text-white font-semibold text-xl shadow">
                    {user?.name ? user.name.charAt(0).toUpperCase() : 'U'}
                </div>

                <div className="flex-1">
                    <h2 className="text-lg font-semibold text-slate-800 dark:text-slate-100">Información del perfil</h2>
                    <p className="text-sm text-slate-500 dark:text-slate-300">
                        Configura tu cuenta y los ajustes de la tienda (nombre, contacto, logo, moneda y más).
                    </p>
                </div>

                <div>
                    <button
                        type="button"
                        onClick={() => setEditing((v) => !v)}
                        className="px-3 py-2 text-sm rounded-md border bg-white/50 dark:bg-slate-700 border-slate-200 dark:border-slate-700 hover:shadow-sm transition"
                    >
                        {editing ? 'Cerrar' : 'Editar'}
                    </button>
                </div>
            </header>

            <form onSubmit={submit} className="mt-6 space-y-6">
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <InputLabel htmlFor="name" value="Nombre completo" />
                        <TextInput
                            id="name"
                            className="mt-1 block w-full"
                            value={data.name}
                            onChange={(e) => setData('name', e.target.value)}
                            required
                            isFocused
                            autoComplete="name"
                            disabled={!editing}
                        />
                        <InputError className="mt-2" message={errors.name} />
                    </div>

                    <div>
                        <InputLabel htmlFor="email" value="Correo" />
                        <TextInput
                            id="email"
                            type="email"
                            className="mt-1 block w-full"
                            value={data.email}
                            onChange={(e) => setData('email', e.target.value)}
                            required
                            autoComplete="username"
                            disabled={!editing}
                        />
                        <InputError className="mt-2" message={errors.email} />
                    </div>
                </div>

                {/* SECCIÓN: Datos de la tienda */}
                <div className="border-t pt-4">
                    <h3 className="text-sm font-medium text-slate-700 dark:text-slate-200">Configuración de la tienda</h3>
                    <p className="text-sm text-slate-500 dark:text-slate-300">Ajustes visibles para la gestión de la tienda.</p>

                    <div className="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <InputLabel htmlFor="store_name" value="Nombre de la tienda" />
                            <TextInput
                                id="store_name"
                                className="mt-1 block w-full"
                                value={data.store_name}
                                onChange={(e) => setData('store_name', e.target.value)}
                                disabled={!editing}
                            />
                            <InputError className="mt-2" message={errors.store_name} />
                        </div>

                        <div>
                            <InputLabel htmlFor="phone" value="Teléfono" />
                            <TextInput
                                id="phone"
                                className="mt-1 block w-full"
                                value={data.phone}
                                onChange={(e) => setData('phone', e.target.value)}
                                disabled={!editing}
                            />
                            <InputError className="mt-2" message={errors.phone} />
                        </div>

                        <div className="md:col-span-2">
                            <InputLabel htmlFor="address" value="Dirección" />
                            <TextInput
                                id="address"
                                className="mt-1 block w-full"
                                value={data.address}
                                onChange={(e) => setData('address', e.target.value)}
                                disabled={!editing}
                            />
                            <InputError className="mt-2" message={errors.address} />
                        </div>

                        <div>
                            <InputLabel htmlFor="currency" value="Moneda" />
                            <select
                                id="currency"
                                value={data.currency}
                                onChange={(e) => setData('currency', e.target.value)}
                                disabled={!editing}
                                className="mt-1 block w-full rounded border bg-white dark:bg-slate-700 border-slate-200 dark:border-slate-700 px-3 py-2"
                            >
                                <option value="USD">USD - Dólar</option>
                                <option value="EUR">EUR - Euro</option>
                                <option value="ARS">ARS - Peso Argentino</option>
                                <option value="MXN">MXN - Peso Mexicano</option>
                            </select>
                            <InputError className="mt-2" message={errors.currency} />
                        </div>

                        <div>
                            <InputLabel htmlFor="timezone" value="Zona horaria" />
                            <select
                                id="timezone"
                                value={data.timezone}
                                onChange={(e) => setData('timezone', e.target.value)}
                                disabled={!editing}
                                className="mt-1 block w-full rounded border bg-white dark:bg-slate-700 border-slate-200 dark:border-slate-700 px-3 py-2"
                            >
                                <option value={Intl.DateTimeFormat().resolvedOptions().timeZone}>{Intl.DateTimeFormat().resolvedOptions().timeZone}</option>
                                <option value="UTC">UTC</option>
                                <option value="America/Argentina/Buenos_Aires">America/Argentina/Buenos_Aires</option>
                                <option value="America/Mexico_City">America/Mexico_City</option>
                            </select>
                            <InputError className="mt-2" message={errors.timezone} />
                        </div>

                        <div className="md:col-span-2 flex items-center gap-3">
                            <input
                                id="enable_online_sales"
                                type="checkbox"
                                checked={data.enable_online_sales}
                                onChange={(e) => setData('enable_online_sales', e.target.checked)}
                                disabled={!editing}
                                className="h-4 w-4"
                            />
                            <label htmlFor="enable_online_sales" className="text-sm text-slate-600 dark:text-slate-300">
                                Habilitar ventas online (mostrar catálogo y aceptar pedidos)
                            </label>
                        </div>

                        <div className="md:col-span-2 flex items-start gap-4">
                            <div className="flex-shrink-0">
                                <div className="w-20 h-20 rounded-md bg-slate-100 dark:bg-slate-700 overflow-hidden">
                                    {logoPreview ? (
                                        <img src={logoPreview} alt="Logo tienda" className="w-full h-full object-cover" />
                                    ) : (
                                        <div className="w-full h-full flex items-center justify-center text-slate-400">Logo</div>
                                    )}
                                </div>
                            </div>

                            <div className="flex-1">
                                <InputLabel value="Logo de la tienda" />
                                <p className="text-sm text-slate-500 dark:text-slate-300 mb-2">Sube un logo para que aparezca en facturas y el catálogo.</p>

                                <input
                                    type="file"
                                    accept="image/*"
                                    ref={logoInputRef}
                                    onChange={handleLogoChange}
                                    className="hidden"
                                    disabled={!editing}
                                />

                                <div className="flex gap-2">
                                    <button type="button" onClick={triggerLogoSelect} disabled={!editing} className="px-3 py-2 bg-white dark:bg-slate-700 border rounded">
                                        Seleccionar logo
                                    </button>
                                    {data.store_logo && editing && (
                                        <button type="button" onClick={() => { setLogoPreview(user.store_logo_url || null); setData('store_logo', null); }} className="px-3 py-2 border rounded">
                                            Revertir
                                        </button>
                                    )}
                                </div>

                                <InputError className="mt-2" message={errors.store_logo} />
                            </div>
                        </div>
                    </div>
                </div>

                <div className="flex items-center gap-4">
                    <PrimaryButton disabled={processing || !editing}>
                        {processing ? 'Guardando...' : 'Guardar cambios'}
                    </PrimaryButton>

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

                    {!editing && (
                        <p className="text-sm text-slate-400 ml-auto">Haz clic en "Editar" para modificar tus datos.</p>
                    )}
                </div>
            </form>
        </section>
    );
}
