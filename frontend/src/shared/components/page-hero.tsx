interface PageHeroProps {
  eyebrow: string;
  title: string;
  children?: React.ReactNode;
}

export function PageHero({ eyebrow, title, children }: PageHeroProps) {
  return (
    <section className="relative mx-[3%] overflow-hidden rounded-[2.5rem] bg-aji px-[6%] py-16 text-crema md:py-24">
      <div aria-hidden="true" className="absolute -top-24 -right-16 size-80 rounded-full bg-amarillo/25" />
      <div aria-hidden="true" className="absolute -bottom-32 right-1/4 size-64 rounded-full bg-aji-oscuro" />
      <div className="relative mx-auto flex max-w-6xl flex-col gap-4">
        <p className="w-fit rounded-full bg-amarillo px-4 py-1 text-base font-bold text-cafe">{eyebrow}</p>
        <h1 className="max-w-3xl text-4xl leading-tight md:text-6xl">{title}</h1>
        {children}
      </div>
    </section>
  );
}
