import { siteConfig } from "@/core/config/site.config";

const { maxGuests, bookingDays, depositPercent, refundHours, name } = siteConfig;

export const policies = [
  {
    id: "reservas",
    title: "Reservas",
    items: [
      "Para reservar en línea es necesario contar con una cuenta e iniciar sesión.",
      `Las reservas se realizan con un mínimo de 2 horas y un máximo de ${bookingDays} días de anticipación.`,
      `Cada reserva en línea admite hasta ${maxGuests} personas. Los bebés no ocupan asiento.`,
      "Se permite una reserva activa por cliente en cada fecha y turno.",
      "Puede elegir su mesa en el plano; si no lo hace, el restaurante asigna una. Las uniones de mesas en línea se ofrecen cuando el grupo no cabe en una sola.",
      "Por razones operativas, el restaurante puede reubicar una reserva en otra mesa.",
    ],
  },
  {
    id: "pagos",
    title: "Adelanto y pagos",
    items: [
      `Si selecciona sus platos al reservar, se abona el ${depositPercent}% del total del pedido.`,
      "Si reserva sin seleccionar platos, se abona un monto fijo por asiento, indicado antes de confirmar.",
      "El saldo y el consumo adicional se cancelan en el restaurante.",
    ],
  },
  {
    id: "cancelaciones",
    title: "Cancelaciones y devoluciones",
    items: [
      `Si cancela con ${refundHours} horas o más de anticipación, se devuelve el adelanto.`,
      `Si cancela con menos de ${refundHours} horas, no procede la devolución.`,
      "Si no se presenta a su reserva, no procede la devolución.",
      "Si el restaurante cancela la reserva, se devuelve el adelanto.",
    ],
  },
  {
    id: "privacidad",
    title: "Privacidad de los datos",
    items: [
      `${name} solicita su nombre, correo y celular para gestionar su cuenta y sus reservas.`,
      "La información sobre alergias, movilidad y comentarios se usa únicamente para atender su visita.",
      "Los datos de quienes postulan a un puesto, incluido el currículum, se usan para el proceso de selección.",
      "Para consultar, corregir o eliminar sus datos, comuníquese con el restaurante por los medios indicados al pie de esta página.",
    ],
  },
] as const;
