"use client";

import { Menu, X } from "lucide-react";
import Link from "next/link";
import { useState } from "react";
import { mainLinks } from "@/core/config/navigation.config";
import { AccountNav } from "./account-nav";

export function HeaderMenu() {
  const [open, setOpen] = useState(false);
  const Icon = open ? X : Menu;

  return (
    <>
      <button
        type="button"
        aria-expanded={open}
        aria-controls="menu-principal"
        aria-label={open ? "Cerrar menú" : "Abrir menú"}
        onClick={() => setOpen(!open)}
        className="flex size-12 items-center justify-center rounded-full bg-arena xl:hidden"
      >
        <Icon aria-hidden="true" />
      </button>
      <nav
        id="menu-principal"
        aria-label="Principal"
        // Al elegir un enlace, el menú del celular se cierra.
        onClick={(event) => (event.target as HTMLElement).closest("a") && setOpen(false)}
        className={`${open ? "flex" : "hidden"} w-full flex-col items-stretch gap-1 py-3 pr-4 text-base xl:flex xl:w-auto xl:flex-row xl:items-center xl:py-0 xl:pr-0`}
      >
        {mainLinks.map((link) => (
          <Link key={link.href} href={link.href} className="rounded-full px-4 py-3 hover:bg-arena">
            {link.label}
          </Link>
        ))}
        <AccountNav />
      </nav>
    </>
  );
}
