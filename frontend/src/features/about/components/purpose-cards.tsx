interface PurposeCardsProps {
  mission: string;
  vision: string;
}

export function PurposeCards({ mission, vision }: PurposeCardsProps) {
  return (
    <section className="mx-auto grid max-w-6xl grid-cols-[repeat(auto-fit,minmax(18rem,1fr))] gap-6 px-[6%]">
      <article className="rounded-[2rem] bg-huacatay p-9 text-crema">
        <h2 className="mb-4 text-3xl">Misión</h2>
        <p className="text-xl">{mission}</p>
      </article>
      <article className="rounded-[2rem] bg-amarillo p-9">
        <h2 className="mb-4 text-3xl">Visión</h2>
        <p className="text-xl">{vision}</p>
      </article>
    </section>
  );
}
