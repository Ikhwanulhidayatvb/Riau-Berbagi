import InputError from "@/Components/InputError";
import InputLabel from "@/Components/InputLabel";
import PrimaryButton from "@/Components/PrimaryButton";
import TextInput from "@/Components/TextInput";
import { Transition } from "@headlessui/react";
import { useForm } from "@inertiajs/react";
import { useMemo, useRef, useState } from "react";

export default function UpdatePasswordForm({ className = "" }) {
    const passwordInput = useRef();
    const currentPasswordInput = useRef();

    const { data, setData, errors, put, reset, processing, recentlySuccessful } =
        useForm({
            current_password: "",
            password: "",
            password_confirmation: "",
        });

    const [show, setShow] = useState({
        current: false,
        new: false,
        confirm: false,
    });

    const updatePassword = (e) => {
        e.preventDefault();

        put(route("password.update"), {
            preserveScroll: true,
            onSuccess: () => reset(),
            onError: (errs) => {
                if (errs.password) {
                    reset("password", "password_confirmation");
                    passwordInput.current?.focus();
                }
                if (errs.current_password) {
                    reset("current_password");
                    currentPasswordInput.current?.focus();
                }
            },
        });
    };

    // ---- password strength (0..4) + label/color
    const strength = useMemo(() => {
        const pw = data.password || "";
        const rules = {
            length: pw.length >= 8,
            upperLower: /[a-z]/.test(pw) && /[A-Z]/.test(pw),
            number: /\d/.test(pw),
            symbol: /[^A-Za-z0-9]/.test(pw),
        };
        const score = Object.values(rules).filter(Boolean).length;
        const label = ["Sangat lemah", "Lemah", "Cukup", "Kuat", "Sangat kuat"][score];
        const cls = [
            "bg-red-500",
            "bg-orange-500",
            "bg-amber-500",
            "bg-emerald-500",
            "bg-emerald-600",
        ][score];

        return { score, label, cls, rules };
    }, [data.password]);

    const Eye = ({ on, onClick }) => (
        <button
            type="button"
            className="absolute inset-y-0 right-3 my-auto text-gray-500 hover:text-gray-700"
            onClick={onClick}
            aria-label={on ? "Sembunyikan password" : "Tampilkan password"}
        >
            {on ? (
                // eye-off
                <svg className="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M2.1 3.51 3.51 2.1l18.38 18.38-1.41 1.41-3.08-3.09A11.77 11.77 0 0 1 12 20C6.5 20 2.1 16.36 1 12c.37-1.42 1.17-2.82 2.3-4.07l-1.2-1.2zm6.2 6.2 1.5 1.5a2.5 2.5 0 0 0 3.29 3.29l1.5 1.5A4.5 4.5 0 0 1 8.3 9.7zM12 6c5.5 0 9.9 3.64 11 8-.27 1.04-.8 2.1-1.56 3.08l-1.47-1.47C20.6 14.42 21 13.22 21 12c-1.5-3.13-5.02-5.5-9-5.5-1.22 0-2.42.24-3.61.7L6.92 6.63C7.9 5.86 8.96 5.33 10 5.06 10.98 5 11.5 6 12 6z" />
                </svg>
            ) : (
                // eye
                <svg className="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 5c5.5 0 9.9 3.64 11 8-1.1 4.36-5.5 8-11 8S2.1 17.36 1 13c1.1-4.36 5.5-8 11-8zm0 2.5C8 7.5 4.5 9.87 3 13c1.5 3.13 5 5.5 9 5.5s7.5-2.37 9-5.5c-1.5-3.13-5-5.5-9-5.5zm0 2a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7z" />
                </svg>
            )}
        </button>
    );

    return (
        <section className={className} aria-labelledby="pwd-title">
            <div className="rounded-2xl border bg-white/80 backdrop-blur shadow-sm ring-1 ring-emerald-100">
                <div className="border-b px-5 py-4">
                    <h2 id="pwd-title" className="text-lg md:text-xl font-semibold text-gray-900">
                        Ubah Password
                    </h2>
                    <p className="mt-1 text-sm text-gray-600">
                        Gunakan kata sandi yang panjang, unik, dan sulit ditebak untuk keamanan akun.
                    </p>
                </div>

                <form onSubmit={updatePassword} className="px-5 py-6 space-y-6">
                    {/* Current */}
                    <div>
                        <InputLabel htmlFor="current_password" value="Password Saat Ini" />
                        <div className="relative">
                            <TextInput
                                id="current_password"
                                ref={currentPasswordInput}
                                value={data.current_password}
                                onChange={(e) => setData("current_password", e.target.value)}
                                type={show.current ? "text" : "password"}
                                className="mt-1 block w-full rounded-xl border-gray-300 text-gray-900 focus:border-emerald-500 focus:ring-emerald-500 pr-10"
                                autoComplete="current-password"
                            />
                            <Eye
                                on={show.current}
                                onClick={() => setShow((s) => ({ ...s, current: !s.current }))}
                            />
                        </div>
                        <InputError message={errors.current_password} className="mt-2" />
                    </div>

                    {/* New */}
                    <div>
                        <InputLabel htmlFor="password" value="Password Baru" />
                        <div className="relative">
                            <TextInput
                                id="password"
                                ref={passwordInput}
                                value={data.password}
                                onChange={(e) => setData("password", e.target.value)}
                                type={show.new ? "text" : "password"}
                                className="mt-1 block w-full rounded-xl border-gray-300 text-gray-900 focus:border-emerald-500 focus:ring-emerald-500 pr-10"
                                autoComplete="new-password"
                                placeholder="Minimal 8 karakter"
                            />
                            <Eye
                                on={show.new}
                                onClick={() => setShow((s) => ({ ...s, new: !s.new }))}
                            />
                        </div>
                        <InputError message={errors.password} className="mt-2" />

                        {/* strength bar */}
                        <div className="mt-3">
                            <div className="h-2 w-full overflow-hidden rounded-full bg-gray-200">
                                <div
                                    className={`h-full transition-all ${strength.cls}`}
                                    style={{ width: `${(strength.score / 4) * 100}%` }}
                                />
                            </div>
                            <p className="mt-1 text-xs text-gray-600">Kekuatan: {strength.label}</p>

                            {/* checklist */}
                            <ul className="mt-2 grid gap-1 text-xs text-gray-600 md:grid-cols-2">
                                {[
                                    { ok: strength.rules.length, text: "≥ 8 karakter" },
                                    { ok: strength.rules.upperLower, text: "Huruf besar & kecil" },
                                    { ok: strength.rules.number, text: "Mengandung angka" },
                                    { ok: strength.rules.symbol, text: "Mengandung simbol" },
                                ].map((r, i) => (
                                    <li key={i} className="inline-flex items-center gap-1.5">
                                        <svg
                                            className={`h-4 w-4 ${r.ok ? "text-emerald-600" : "text-gray-300"
                                                }`}
                                            viewBox="0 0 24 24"
                                            fill="currentColor"
                                        >
                                            <path d="M9 12.75 11.25 15l3.75-4.5 1.5 1.25L11.25 18 7.5 14.25l1.5-1.5z" />
                                        </svg>
                                        {r.text}
                                    </li>
                                ))}
                            </ul>
                        </div>
                    </div>

                    {/* Confirm */}
                    <div>
                        <InputLabel htmlFor="password_confirmation" value="Konfirmasi Password Baru" />
                        <div className="relative">
                            <TextInput
                                id="password_confirmation"
                                value={data.password_confirmation}
                                onChange={(e) => setData("password_confirmation", e.target.value)}
                                type={show.confirm ? "text" : "password"}
                                className="mt-1 block w-full rounded-xl border-gray-300 text-gray-900 focus:border-emerald-500 focus:ring-emerald-500 pr-10"
                                autoComplete="new-password"
                            />
                            <Eye
                                on={show.confirm}
                                onClick={() => setShow((s) => ({ ...s, confirm: !s.confirm }))}
                            />
                        </div>
                        <InputError message={errors.password_confirmation} className="mt-2" />
                    </div>

                    {/* Actions */}
                    <div className="flex items-center gap-4">
                        <PrimaryButton
                            disabled={processing}
                            className="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-white hover:bg-emerald-700 focus:ring-emerald-500"
                        >
                            {processing && (
                                <svg className="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                                    <circle
                                        className="opacity-25"
                                        cx="12"
                                        cy="12"
                                        r="10"
                                        stroke="currentColor"
                                        strokeWidth="4"
                                    />
                                    <path
                                        className="opacity-75"
                                        fill="currentColor"
                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                                    />
                                </svg>
                            )}
                            Simpan
                        </PrimaryButton>

                        <Transition
                            show={recentlySuccessful}
                            enter="transition-opacity duration-300"
                            enterFrom="opacity-0"
                            enterTo="opacity-100"
                            leave="transition-opacity duration-500"
                            leaveFrom="opacity-100"
                            leaveTo="opacity-0"
                        >
                            <p className="text-sm text-emerald-700">Password berhasil diperbarui.</p>
                        </Transition>
                    </div>
                </form>
            </div>
        </section>
    );
}
