import DangerButton from "@/Components/DangerButton";
import InputError from "@/Components/InputError";
import InputLabel from "@/Components/InputLabel";
import Modal from "@/Components/Modal";
import SecondaryButton from "@/Components/SecondaryButton";
import TextInput from "@/Components/TextInput";
import { useForm } from "@inertiajs/react";
import { useEffect, useRef, useState, useMemo } from "react";

export default function DeleteUserForm({ className = "" }) {
    const [confirming, setConfirming] = useState(false);
    const [showPw, setShowPw] = useState(false);
    const [phrase, setPhrase] = useState(""); // ketik HAPUS untuk konfirmasi
    const passwordInput = useRef(null);

    const {
        data,
        setData,
        delete: destroy,
        processing,
        reset,
        errors,
        clearErrors,
    } = useForm({ password: "" });

    const open = () => setConfirming(true);
    const close = () => {
        setConfirming(false);
        clearErrors();
        reset();
        setPhrase("");
        setShowPw(false);
    };

    const canDelete = useMemo(
        () => phrase.trim().toUpperCase() === "HAPUS" && !!data.password && !processing,
        [phrase, data.password, processing]
    );

    const submit = (e) => {
        e.preventDefault();
        if (!canDelete) return;

        destroy(route("profile.destroy"), {
            preserveScroll: true,
            onSuccess: close,
            onError: () => passwordInput.current?.focus(),
            onFinish: () => reset(),
        });
    };

    useEffect(() => {
        if (confirming) {
            // fokuskan input password ketika modal muncul
            setTimeout(() => passwordInput.current?.focus(), 50);
        }
    }, [confirming]);

    return (
        <section className={`space-y-6 ${className}`}>
            <header>
                <h2 className="text-lg md:text-xl font-semibold text-gray-900">Hapus Akun</h2>
                <p className="mt-1 text-sm text-gray-600">
                    Setelah akun dihapus, seluruh data dan sumber daya milikmu akan dihapus permanen.
                    Pastikan kamu sudah mengunduh data penting sebelum melanjutkan.
                </p>
            </header>

            <DangerButton onClick={open} className="rounded-xl">Hapus Akun</DangerButton>

            <Modal show={confirming} onClose={close}>
                <form onSubmit={submit} className="p-6">
                    <div className="flex items-start gap-3">
                        <div className="mt-1 rounded-full bg-red-100 text-red-600 p-2">
                            <svg className="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2a10 10 0 1010 10A10.011 10.011 0 0012 2zm1 14h-2v-2h2zm0-4h-2V7h2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 className="text-lg font-semibold text-gray-900">
                                Yakin ingin menghapus akun?
                            </h3>
                            <p className="mt-1 text-sm text-gray-600">
                                Tindakan ini tidak dapat dibatalkan. Ketik{" "}
                                <span className="font-semibold">HAPUS</span> lalu masukkan kata sandi
                                untuk konfirmasi.
                            </p>
                        </div>
                    </div>

                    <div className="mt-6">
                        <InputLabel htmlFor="confirm_phrase" value='Ketik "HAPUS"' />
                        <TextInput
                            id="confirm_phrase"
                            value={phrase}
                            onChange={(e) => setPhrase(e.target.value)}
                            className="mt-1 block w-full rounded-xl"
                            placeholder="HAPUS"
                        />
                    </div>

                    <div className="mt-4">
                        <InputLabel htmlFor="password" value="Password" />
                        <div className="relative">
                            <TextInput
                                id="password"
                                type={showPw ? "text" : "password"}
                                name="password"
                                ref={passwordInput}
                                value={data.password}
                                onChange={(e) => setData("password", e.target.value)}
                                className="mt-1 block w-full rounded-xl pr-10"
                                placeholder="Password akun"
                            />
                            <button
                                type="button"
                                onClick={() => setShowPw((v) => !v)}
                                className="absolute inset-y-0 right-3 my-auto text-gray-500 hover:text-gray-700"
                                aria-label={showPw ? "Sembunyikan password" : "Tampilkan password"}
                            >
                                {showPw ? (
                                    <svg className="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M2.1 3.51 3.51 2.1l18.38 18.38-1.41 1.41-3.08-3.09A11.77 11.77 0 0 1 12 20C6.5 20 2.1 16.36 1 12c.37-1.42 1.17-2.82 2.3-4.07l-1.2-1.2zM12 6c5.5 0 9.9 3.64 11 8-.27 1.04-.8 2.1-1.56 3.08l-1.47-1.47C20.6 14.42 21 13.22 21 12c-1.5-3.13-5.02-5.5-9-5.5-1.22 0-2.42.24-3.61.7L12 6z" />
                                    </svg>
                                ) : (
                                    <svg className="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 5c5.5 0 9.9 3.64 11 8-1.1 4.36-5.5 8-11 8S2.1 17.36 1 13c1.1-4.36 5.5-8 11-8zm0 2.5C8 7.5 4.5 9.87 3 13c1.5 3.13 5 5.5 9 5.5s7.5-2.37 9-5.5c-1.5-3.13-5-5.5-9-5.5zm0 2a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7z" />
                                    </svg>
                                )}
                            </button>
                        </div>
                        <InputError message={errors.password} className="mt-2" />
                    </div>

                    <div className="mt-6 flex justify-end gap-3">
                        <SecondaryButton type="button" onClick={close} className="rounded-xl">
                            Batal
                        </SecondaryButton>

                        <DangerButton
                            className="ms-1 rounded-xl inline-flex items-center gap-2"
                            disabled={!canDelete}
                        >
                            {processing && (
                                <svg className="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                                </svg>
                            )}
                            Hapus Akun
                        </DangerButton>
                    </div>
                </form>
            </Modal>
        </section>
    );
}
