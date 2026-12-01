import Link from "next/link";
import { siteConfig } from "@/core/config/site.config";
import { ButtonLink } from "@/shared/components/button-link";

const links = [
  { label: "Carta", href: siteConfig.routes.menu },
  { label: "Visítanos", href: siteConfig.routes.visit },
  { label: "Iniciar sesión", href: siteConfig.routes.signIn },
];

export function Header() {
  return (
    <header className="flex flex-wrap items-center justify-between gap-4 px-[6%] py-5">
      <Link href={siteConfig.routes.home} className="font-titulo text-3xl font-bold text-aji">
        {siteConfig.name}
      </Link>
      <nav aria-label="Principal" className="flex flex-wrap items-center gap-x-7 gap-y-2">
        {links.map((link) => (
          <Link key={link.href} href={link.href} prefetch={false} className="py-3 hover:text-aji">
            {link.label}
          </Link>
        ))}
        <ButtonLink href={siteConfig.routes.booking}>Reservar mesa</ButtonLink>
      </nav>
    </header>
  );
}
