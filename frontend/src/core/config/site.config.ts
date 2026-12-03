export const siteConfig = {
  name: "Rincón Criollo",
  description:
    "Restaurante de cocina criolla peruana. Reserva tu mesa para almorzar o cenar en familia.",
  foundedIn: 2015,
  opensAt: "12:00",
  closesAt: "23:00",
  maxGuests: 10,
  bookingDays: 30,
  shifts: [
    { name: "Almuerzo", from: "12:00", to: "16:30" },
    { name: "Cena", from: "17:00", to: "21:00" },
  ],
  // Deben coincidir con `backend/config/reservas.php`.
  depositPercent: 50,
  // Ocultos para la presentación local. Las licencias CC BY exigen mostrarlos si la web se publica.
  showPhotoCredits: false as boolean,
  refundHours: 24,
  routes: {
    home: "/",
    menu: "/carta",
    about: "/nosotros",
    careers: "/equipo",
    signIn: "/ingresar",
    recover: "/recuperar",
    booking: "/reservar",
    myBookings: "/mis-reservas",
    policies: "/politicas",
    admin: "/admin",
    visit: "/#visitanos",
  },
} as const;
