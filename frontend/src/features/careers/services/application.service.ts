import { apiRequest } from "@/core/api/api-client";
import type { Application } from "../models/application.schema";

export async function sendApplication({ cv, ...fields }: Application): Promise<void> {
  const body = new FormData();

  Object.entries(fields).forEach(([name, value]) => body.append(name, value));
  body.append("cv", cv[0]);

  await apiRequest("/postulaciones", { method: "POST", body });
}
