/** Isotipo: un ají amarillo dentro de un plato rojo. Mismo dibujo que `app/icon.svg`. */
export function LogoMark({ className = "size-10" }: { className?: string }) {
  return (
    <svg viewBox="0 0 64 64" aria-hidden="true" className={`shrink-0 ${className}`}>
      <circle cx="32" cy="32" r="31" fill="#9B2C1F" />
      <circle cx="32" cy="32" r="25" fill="none" stroke="#FFF8EC" strokeWidth="2" />
      <path d="M40 22c6 8 3 21-8 25-5 2-11 1-14-2 8 0 12-4 13-11 1-6 3-11 9-12z" fill="#F2A900" />
      <path d="M40 23c-1-5 2-9 7-9" fill="none" stroke="#6FA57F" strokeWidth="4" strokeLinecap="round" />
    </svg>
  );
}
