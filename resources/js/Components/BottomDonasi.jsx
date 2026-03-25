import React, { useState, useEffect } from "react";
import { createPortal } from "react-dom";

export default function BottomDonasi({ campaign }) {
    const [open, setOpen] = useState(false);

    const shareUrl = `${window.location.origin}/donasi/campaign/${campaign.id}/detail`;
    const message = `Mari Berdonasi untuk ${campaign.title}\n${shareUrl}`;
    const whatsappUrl = `https://wa.me/?text=${encodeURIComponent(message)}`;

    // lock scroll saat modal buka (opsional)
    useEffect(() => {
        if (!open) return;
        const prev = document.body.style.overflow;
        document.body.style.overflow = "hidden";
        return () => (document.body.style.overflow = prev);
    }, [open]);

    return (
        <>
            <div className={`fixed inset-x-0 bottom-0 ${open ? 'z-10' : 'z-30'} bg-gray/95 backdrop-blur border-t py-2`}>
                <div className="max-w-5xl mx-auto px-4 flex gap-2">
                    <button className="btn btn-outline bg-white text-black w-1/3 text-sm" onClick={() => setOpen(true)}>Share</button>
                    <a href={`/create/${campaign.id}/donasi`} className="btn btn-primary w-2/3 text-sm">Donasi Sekarang</a>
                </div>
            </div>

            {open && createPortal(
                <div className="fixed inset-0 z-50">
                    <div className="absolute inset-0 bg-black/50" onClick={() => setOpen(false)} />
                    <div className="absolute inset-x-0 bottom-0 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2
                          bg-black rounded-xl shadow-xl p-6 w-full sm:w-[420px]">
                        <h3 className="font-bold text-lg mb-4">Bagikan Melalui</h3>
                        <div className="grid grid-cols-3 gap-4 justify-items-center">
                            <a href={whatsappUrl} target="_blank" rel="noopener noreferrer" className="text-center">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" className="w-12 h-12 mx-auto" />
                                <p className="text-sm mt-1">WhatsApp</p>
                            </a>
                        </div>
                        <div className="mt-6 text-right">
                            <button className="btn btn-sm" onClick={() => setOpen(false)}>Tutup</button>
                        </div>
                    </div>
                </div>,
                document.body
            )}
        </>
    );
}
