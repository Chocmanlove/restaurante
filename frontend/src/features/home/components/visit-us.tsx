import { Suspense } from "react";
import { LocalContact, LocalMap } from "./local-location";

interface Shift {
  name: string;
  from: string;
  to: string;
}

interface VisitUsProps {
  opensAt: string;
  closesAt: string;
  shifts: readonly Shift[];
}

export function VisitUs({ opensAt, closesAt, shifts }: VisitUsProps) {
  return (
    <section
      id="visitanos"
      className="mx-[3%] flex scroll-mt-28 flex-wrap gap-10 rounded-[2.5rem] bg-huacatay px-[6%] py-14 text-crema"
    >
      <div className="flex flex-[1_1_18rem] flex-col gap-4">
        <h2 className="text-4xl">Visítanos</h2>
        <p>
          Todos los días, de {opensAt} a {closesAt}.
        </p>
        <ul className="flex flex-wrap gap-3">
          {shifts.map((shift) => (
            <li key={shift.name} className="rounded-3xl bg-huacatay-oscuro px-5 py-3">
              <strong className="block">{shift.name}</strong>
              Reservas de {shift.from} a {shift.to}
            </li>
          ))}
        </ul>
        <Suspense fallback={null}>
          <LocalContact />
        </Suspense>
      </div>
      <div className="min-h-60 flex-[1_1_18rem] overflow-hidden rounded-[2rem] bg-huacatay-oscuro">
        <Suspense fallback={null}>
          <LocalMap />
        </Suspense>
      </div>
    </section>
  );
}
