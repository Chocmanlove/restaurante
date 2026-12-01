import Link from "next/link";

const variants = {
  primary: "bg-aji text-crema hover:bg-aji-oscuro",
  accent: "bg-amarillo text-cafe hover:bg-white",
  ghost: "border-2 border-current hover:bg-white/15",
} as const;

interface ButtonLinkProps {
  href: string;
  variant?: keyof typeof variants;
  children: React.ReactNode;
}

export function ButtonLink({ href, variant = "primary", children }: ButtonLinkProps) {
  return (
    <Link
      href={href}
      className={`inline-flex min-h-12 items-center justify-center rounded-full px-7 font-bold transition hover:-translate-y-0.5 motion-reduce:transform-none ${variants[variant]}`}
    >
      {children}
    </Link>
  );
}
