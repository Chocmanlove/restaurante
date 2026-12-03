import { ButtonLink } from "@/shared/components/button-link";
import { SitePhoto } from "./site-photo";

interface HeroProps {
  bookingHref: string;
  menuHref: string;
  foundedIn: number;
}

export function Hero({ bookingHref, menuHref, foundedIn }: HeroProps) {
  return (
    <section className="relative mx-[3%] overflow-hidden rounded-[2.5rem] bg-aji text-crema">
      <div aria-hidden="true" className="absolute -top-40 -left-24 size-96 rounded-full bg-aji-oscuro" />
      <div className="relative mx-auto flex max-w-7xl flex-wrap items-center gap-10 px-[6%] py-14 md:py-20">
        <div className="flex flex-[1_1_20rem] flex-col items-start gap-6">
          <p className="rounded-full bg-white/15 px-4 py-1 text-base font-bold">Sabor criollo desde {foundedIn}</p>
          <h1 className="text-5xl leading-[1.05] md:text-7xl">El sabor de casa, servido en tu mesa</h1>
          <p className="max-w-md text-xl">Cocina criolla peruana para almorzar y cenar en familia.</p>
          <div className="flex flex-wrap gap-3">
            <ButtonLink href={bookingHref} variant="accent">
              Reservar mesa
            </ButtonLink>
            <ButtonLink href={menuHref} variant="ghost">
              Ver la carta
            </ButtonLink>
          </div>
        </div>
        <div className="relative mx-auto flex aspect-square w-full max-w-md flex-[1_1_18rem] items-center justify-center">
          <div aria-hidden="true" className="absolute inset-0 rounded-[42%_58%_63%_37%/45%_40%_60%_55%] bg-amarillo" />
          <SitePhoto section="portada" alt="Lomo saltado con papas fritas y arroz" className="relative size-[82%] rounded-full border-8 border-crema shadow-2xl" />
        </div>
      </div>
    </section>
  );
}
