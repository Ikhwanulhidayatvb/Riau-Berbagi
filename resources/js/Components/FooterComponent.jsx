import React from "react";

export default function FooterComponent() {
    return (
        <div>
            <footer className="footer sm:footer-horizontal footer-center text-neutral-content items-center p-3 bg-green-600">
            <aside className="grid-flow-col items-center">
                <p className="font-bold text-black">Copyright © {new Date().getFullYear()} Riau Berbagi</p>
            </aside>
            </footer>
        </div>
    );
}
