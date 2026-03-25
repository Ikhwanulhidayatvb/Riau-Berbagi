import { Link } from "@inertiajs/react";
import React from "react";

export default function BottomNavbar() {
    return (
        <div className="fixed bottom-1 flex w-full container">
            <div className="btm-nav grid grid-cols-5 mx-auto max-w-screen-sm">
                <Link href="/homepage">
                    <button
                        className={
                            window.location.pathname === "/homepage"
                                ? "text-primary active"
                                : "text-secondary"
                        }
                    >
                        <i className="bi bi-house"></i>
                    </button>
                </Link>
            </div>
        </div>
    );
}
