export const siteConfig = {
  name: "Rincón Criollo",
  description:
    "Restaurante de cocina criolla peruana. Reserva tu mesa para almorzar o cenar en familia.",
  address: "[Dirección]",
  phone: "[Teléfono]",
  opensAt: "12:00",
  closesAt: "23:00",
  shifts: [
    { name: "Almuerzo", from: "12:00", to: "16:30" },
    { name: "Cena", from: "17:00", to: "21:00" },
  ],
  routes: {
    home: "/",
    menu: "/carta",
    signIn: "/ingresar",
    booking: "/reservar",
    visit: "/#visitanos",
  },
} as const;
