import { PageSection } from "@/shared/components/page-section";
import { policies } from "../models/policies.content";

export function PoliciesPage() {
  return (
    <PageSection title="Políticas del restaurante">
      {policies.map((section) => (
        <section key={section.id} id={section.id} className="flex flex-col gap-3 rounded-3xl bg-white p-6 shadow-suave">
          <h2 className="text-2xl">{section.title}</h2>
          <ul className="flex list-disc flex-col gap-2 pl-5">
            {section.items.map((item) => <li key={item}>{item}</li>)}
          </ul>
        </section>
      ))}
    </PageSection>
  );
}
