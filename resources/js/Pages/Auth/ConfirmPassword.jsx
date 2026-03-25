import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, useForm, Link } from '@inertiajs/react';

export default function ConfirmPassword() {
    const { data, setData, post, processing, errors, reset } = useForm({
        password: '',
    });

    const submit = async (e) => {
        e.preventDefault();
        try { await window.axios.get('/sanctum/csrf-cookie'); } catch { }
        post(route('password.confirm', undefined, false), {
            preserveScroll: true,
            onFinish: () => {
                reset('password');
                document.getElementById('password')?.focus();
            },
        });
    };

    return (
        <GuestLayout>
            <Head title="Konfirmasi Kata Sandi | Riau Berbagi" />

            {/* HEADER BRAND */}
            <div className="mb-6 sm:mb-8 text-center sm:text-left">
                <span className="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                    💚 Riau Berbagi
                    <span className="hidden sm:inline">• keamanan akun lebih utama</span>
                </span>
                <h1 className="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight text-gray-900">
                    Konfirmasi <span className="text-emerald-600">Kata Sandi</span>
                </h1>
                <p className="mt-2 text-gray-600">
                    Ini area yang sensitif. Mohon masukkan kata sandi untuk melanjutkan.
                </p>
            </div>

            {/* CARD FORM */}
            <div className="relative">
                <div className="absolute -inset-0.5 rounded-2xl bg-gradient-to-r from-emerald-400 via-cyan-400 to-emerald-600 opacity-20 blur-md"></div>
                <div className="relative rounded-2xl border border-gray-100 bg-white/90 p-6 shadow-xl backdrop-blur">
                    <form onSubmit={submit} className="space-y-5">
                        <div>
                            <InputLabel htmlFor="password" value="Kata sandi" />
                            <TextInput
                                id="password"
                                type="password"
                                name="password"
                                value={data.password}
                                placeholder="••••••••"
                                className="mt-1 block w-full"
                                isFocused
                                autoComplete="current-password"
                                onChange={(e) => setData('password', e.target.value)}
                            />
                            <InputError message={errors.password} className="mt-2" />
                        </div>

                        <div className="flex items-center justify-between gap-3">
                            <p className="text-xs text-gray-500">
                                Demi keamanan, langkah ini mungkin diminta kembali setelah beberapa waktu.
                            </p>
                            <PrimaryButton className="ms-4" disabled={processing}>
                                {processing ? 'Memverifikasi…' : 'Konfirmasi'}
                            </PrimaryButton>
                        </div>

                        <div className="text-center">
                            <Link
                                href={route('homepage', undefined, false)}
                                className="text-sm font-medium text-emerald-700 hover:underline"
                            >
                                Kembali ke beranda
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </GuestLayout>
    );
}
