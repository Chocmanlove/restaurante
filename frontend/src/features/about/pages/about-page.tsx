import { siteConfig } from "@/core/config/site.config";
import { ButtonLink } from "@/shared/components/button-link";
import { PageHero } from "@/shared/components/page-hero";
import { PurposeCards } from "../components/purpose-cards";
import { ValueList } from "../components/value-list";
import { mission, story, values, vision } from "../models/about.content";

export function AboutPage() {
  return (
    <>
      <PageHero eyebrow="Nuestra historia" title="Una tradición que nace del corazón" />
      <section className="mx-auto flex max-w-6xl flex-wrap items-start gap-10 px-[6%] py-16">
        <p className="flex-[1_1_14rem] font-titulo text-8xl font-bold text-aji md:text-9xl">
          <span className="block font-sans text-xl text-cafe">Desde</span>
          {siteConfig.foundedIn}
        </p>
        <div className="flex flex-[2_1_22rem] flex-col gap-5 text-xl leading-relaxed">
          {story.map((paragraph) => (
            <p key={paragraph}>{paragraph}</p>
          ))}
          <div>
            <ButtonLink href={siteConfig.routes.booking}>Reservar mesa</ButtonLink>
          </div>
        </div>
      </section>
      <PurposeCards mission={mission} vision={vision} />
      <ValueList values={values} />
    </>
  );
}
