import { ButtonLink } from "@/shared/components/button-link";
import { SitePhoto } from "./site-photo";

interface StoryTeaserProps {
  foundedIn: number;
  aboutHref: string;
  careersHref: string;
}

export function StoryTeaser({ foundedIn, aboutHref, careersHref }: StoryTeaserProps) {
  return (
    <section className="mx-auto grid max-w-7xl grid-cols-[repeat(auto-fit,minmax(18rem,1fr))] gap-6 px-[6%] pb-20">
      <article className="flex flex-col items-start gap-4 rounded-[2rem] bg-arena p-9">
        <SitePhoto section="historia" alt="Anticuchos con choclo y salsa criolla" className="aspect-video w-full rounded-3xl" />
        <h2 className="text-3xl">Nuestra historia</h2>
        <p>
          Desde {foundedIn}, un emprendimiento familiar impulsado por el amor a la cocina peruana.
        </p>
        <div className="mt-auto">
          <ButtonLink href={aboutHref}>Conócenos</ButtonLink>
        </div>
      </article>
      <article className="flex flex-col items-start gap-4 rounded-[2rem] bg-amarillo p-9">
        <SitePhoto section="equipo" alt="Cocineros emplatando en la cocina" className="aspect-video w-full rounded-3xl" />
        <h2 className="text-3xl">Únete al equipo</h2>
        <p>¿Te apasiona la gastronomía y atender con calidez? Queremos conocerte.</p>
        <div className="mt-auto">
          <ButtonLink href={careersHref}>Postular</ButtonLink>
        </div>
      </article>
    </section>
  );
}
