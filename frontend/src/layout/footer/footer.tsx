import Link from "next/link";
import { Suspense } from "react";
import { mainLinks } from "@/core/config/navigation.config";
import { siteConfig } from "@/core/config/site.config";
import { FooterContact } from "./footer-contact";

export function Footer() {
  return (
    <footer className="mt-10 rounded-t-[2.5rem] bg-cafe px-[6%] py-12 text-crema">
      <div className="mx-auto flex max-w-7xl flex-wrap justify-between gap-8">
        <div className="max-w-sm">
          <p className="font-titulo text-3xl font-bold text-amarillo">{siteConfig.name}</p>
          <p className="mt-2">Una tradición que nace del corazón, desde {siteConfig.foundedIn}.</p>
        </div>
        <nav aria-label="Pie de página" className="flex flex-col">
          {mainLinks.map((link) => (
            <Link key={link.href} href={link.href} className="py-2 hover:text-amarillo">
              {link.label}
            </Link>
          ))}
          <Link href={siteConfig.routes.policies} className="py-2 hover:text-amarillo">
            Políticas
          </Link>
        </nav>
        <address className="not-italic">
          <p>
            Todos los días, {siteConfig.opensAt} a {siteConfig.closesAt}
          </p>
          <Suspense fallback={null}>
            <FooterContact />
          </Suspense>
        </address>
      </div>
    </footer>
  );
}
