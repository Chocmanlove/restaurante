import { ButtonLink } from "@/shared/components/button-link";

export function Hero({ bookingHref }: { bookingHref: string }) {
  return (
    <section className="flex flex-wrap bg-aji text-crema">
      <div className="flex flex-[1_1_20rem] flex-col items-start justify-center gap-6 px-[6%] py-18">
        <h1 className="text-4xl leading-tight md:text-6xl">El sabor de casa, servido en tu mesa</h1>
        <p className="text-xl">Cocina criolla peruana para almorzar y cenar en familia.</p>
        <ButtonLink href={bookingHref} variant="accent">
          Reservar mesa
        </ButtonLink>
      </div>
      <div className="flex min-h-72 flex-[1_1_20rem] items-center justify-center bg-aji-oscuro md:min-h-120">
        Foto principal del restaurante
      </div>
    </section>
  );
}
