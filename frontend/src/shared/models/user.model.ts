export type Role = "cliente" | "mesero" | "cocinero" | "administrador";

export interface User {
  uuid: string;
  nombre: string;
  correo: string;
  celular: string;
  rol: Role;
}

export type Session = Pick<User, "nombre" | "rol">;
