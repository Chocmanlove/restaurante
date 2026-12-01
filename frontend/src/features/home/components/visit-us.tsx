interface Shift {
  name: string;
  from: string;
  to: string;
}

interface VisitUsProps {
  opensAt: string;
  closesAt: string;
  shifts: readonly Shift[];
  address: string;
  phone: string;
}

export function VisitUs({ opensAt, closesAt, shifts, address, phone }: VisitUsProps) {
  return (
    <section id="visitanos" className="flex flex-wrap gap-12 bg-huacatay px-[6%] py-16 text-crema">
      <div className="flex-[1_1_18rem]">
        <h2 className="mb-4 text-4xl">Visítanos</h2>
        <p>
          Todos los días, de {opensAt} a {closesAt}.
        </p>
        {shifts.map((shift) => (
          <p key={shift.name}>
            {shift.name}: reservas de {shift.from} a {shift.to}.
          </p>
        ))}
        <address className="mt-4 not-italic">
          {address} · {phone}
        </address>
      </div>
      <div className="flex min-h-60 flex-[1_1_18rem] items-center justify-center rounded-xl bg-huacatay-oscuro">
        Mapa de ubicación
      </div>
    </section>
  );
}
