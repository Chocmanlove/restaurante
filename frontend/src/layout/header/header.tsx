import Link from "next/link";
import { siteConfig } from "@/core/config/site.config";
import { LogoMark } from "@/shared/components/logo";
import { HeaderMenu } from "./header-menu";

export function Header() {
  return (
    <header className="sticky top-0 z-20 px-[3%] py-3">
      <div className="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-6 rounded-[2rem] border border-white/60 bg-white/85 py-2 pr-2 pl-6 shadow-suave backdrop-blur-md">
        <Link href={siteConfig.routes.home} className="flex items-center gap-2 font-titulo text-2xl font-bold text-aji">
          <LogoMark />
          {siteConfig.name}
        </Link>
        <HeaderMenu />
      </div>
    </header>
  );
}
