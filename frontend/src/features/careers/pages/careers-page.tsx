import { PageHero } from "@/shared/components/page-hero";
import { ApplicationForm } from "../components/application-form";

export function CareersPage() {
  return (
    <>
      <PageHero eyebrow="Únete al equipo" title="¿Quisieras ser parte del equipo de Rincón Criollo?">
        <p className="max-w-xl text-xl">Déjanos tus datos y tu CV. Nos encantará conocerte.</p>
      </PageHero>
      <div className="mx-auto max-w-4xl px-[6%] py-12">
        <ApplicationForm />
      </div>
    </>
  );
}
