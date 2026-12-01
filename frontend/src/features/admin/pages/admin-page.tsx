"use client";

import { useState } from "react";
import { Button } from "@/components/ui/button";
import { PageSection } from "@/shared/components/page-section";
import { ApplicationList } from "../components/application-list";
import { BookingReport } from "../components/booking-report";
import { ResourceManager } from "../components/resource-manager";
import { resources } from "../models/resources.config";

const extraSections = [
  { id: "postulaciones", label: "Postulaciones", Section: ApplicationList },
  { id: "reportes", label: "Reportes", Section: BookingReport },
];
const tabs = [...resources.map((r) => ({ id: r.path, label: r.title })), ...extraSections];

export function AdminPage() {
  const [tab, setTab] = useState(tabs[0].id);
  const resource = resources.find((r) => r.path === tab);
  const Section = extraSections.find((s) => s.id === tab)?.Section;

  return (
    <PageSection title="Administración" wide>
      <nav aria-label="Secciones" className="flex flex-wrap gap-2">
        {tabs.map((item) => (
          <Button key={item.id} type="button" variant={item.id === tab ? "default" : "outline"} aria-current={item.id === tab} onClick={() => setTab(item.id)}>
            {item.label}
          </Button>
        ))}
      </nav>
      {resource ? <ResourceManager key={resource.path} resource={resource} /> : null}
      {Section ? <Section /> : null}
    </PageSection>
  );
}
