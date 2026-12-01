import type { ShiftAvailability } from "../models/booking-form.schema";

interface HourPickerProps {
  shifts: ShiftAvailability[];
  selected: string;
  onSelect: (hour: string) => void;
}

export function HourPicker({ shifts, selected, onSelect }: HourPickerProps) {
  return (
    <>
      {shifts.map((shift) => (
        <div key={shift.uuid} className="flex flex-col gap-2">
          <h3 className="font-sans text-lg">{shift.nombre}</h3>
          {shift.horas.length === 0 ? <p>Sin mesas disponibles.</p> : null}
          <div className="flex flex-wrap gap-2">
            {shift.horas.map((hour) => (
              <button
                key={hour}
                type="button"
                aria-pressed={hour === selected}
                onClick={() => onSelect(hour)}
                className="min-h-11 rounded-full border border-input bg-white px-5 aria-pressed:border-2 aria-pressed:border-cafe aria-pressed:bg-amarillo aria-pressed:font-bold"
              >
                {hour}
              </button>
            ))}
          </div>
        </div>
      ))}
    </>
  );
}
