import { apiRequest } from "@/core/api/api-client";
import { siteConfig } from "@/core/config/site.config";
import { saveSession } from "@/core/services/session.service";
import type { Role, User } from "@/shared/models/user.model";

const homeByRole: Record<Role, string> = {
  cliente: siteConfig.routes.booking,
  mesero: siteConfig.routes.admin,
  cocinero: siteConfig.routes.admin,
  administrador: siteConfig.routes.admin,
};

/** Solo acepta rutas internas, para no redirigir a otro sitio. */
function destination(user: User, returnTo: string | null): string {
  const internal = returnTo !== null && /^\/(?![/\\])/.test(returnTo);

  return internal && user.rol === "cliente" ? returnTo : homeByRole[user.rol];
}

export async function authenticate(path: "/sesion" | "/registro", body: unknown, returnTo: string | null): Promise<string> {
  const user = await apiRequest<User>(path, { method: "POST", body });
  saveSession(user);

  return destination(user, returnTo);
}
