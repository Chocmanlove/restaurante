export type Role = "cliente" | "recepcion" | "administrador";

export interface User {
  uuid: string;
  nombre: string;
  correo: string;
  celular: string;
  rol: Role;
}

export type Session = Pick<User, "nombre" | "rol">;
