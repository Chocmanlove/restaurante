import type { Role } from "@/shared/models/user.model";
import { ReceptionPage } from "@/features/reception/pages/reception-page";
import { ApplicationList } from "../components/application-list";
import { AuditLog } from "../components/audit-log";
import { BookingFeeForm } from "../components/booking-fee-form";
import { BookingReport } from "../components/booking-report";
import { DashboardSummary } from "../components/dashboard-summary";
import { KitchenOrders } from "../components/kitchen-orders";
import { LocalInfoForm } from "../components/local-info-form";
import { ResourceManager } from "../components/resource-manager";
import { SiteImages } from "../components/site-images";
import { TableFaults } from "../components/table-faults";
import { resources } from "./resources.config";

export interface DashboardSection {
  id: string;
  label: string;
  group: string;
  roles: Role[];
  content: React.ReactNode;
}

const admin: Role[] = ["administrador"];

function crud(path: string, group: string): DashboardSection {
  const resource = resources.find((item) => item.path === path)!;

  return { id: path, label: resource.title, group, roles: admin, content: <ResourceManager key={path} resource={resource} /> };
}

export const sections: DashboardSection[] = [
  { id: "resumen", label: "Resumen", group: "General", roles: admin, content: <DashboardSummary /> },
  { id: "reportes", label: "Reportes", group: "General", roles: admin, content: <BookingReport /> },
  { id: "auditoria", label: "Auditoría", group: "General", roles: admin, content: <AuditLog /> },
  { id: "salon", label: "Reservas y salón", group: "Operación", roles: ["administrador", "mesero"], content: <ReceptionPage /> },
  { id: "cocina", label: "Pedidos de cocina", group: "Operación", roles: ["administrador", "cocinero"], content: <KitchenOrders /> },
  { id: "averias", label: "Estado de mesas", group: "Operación", roles: ["administrador", "mesero", "cocinero"], content: <TableFaults /> },
  crud("platos", "Carta"),
  crud("categorias-platos", "Carta"),
  { id: "fotos", label: "Fotos del sitio", group: "Carta", roles: admin, content: <SiteImages /> },
  { id: "datos-local", label: "Dirección y mapa", group: "Local", roles: admin, content: <LocalInfoForm /> },
  { id: "cobro", label: "Cobro de reserva", group: "Local", roles: admin, content: <BookingFeeForm /> },
  crud("mesas", "Local"),
  crud("combinaciones", "Local"),
  crud("zonas", "Local"),
  crud("turnos", "Local"),
  crud("usuarios", "Personas"),
  { id: "postulaciones", label: "Postulaciones", group: "Personas", roles: admin, content: <ApplicationList /> },
];
