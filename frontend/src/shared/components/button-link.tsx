import Link from "next/link";

const variants = {
  primary: "bg-aji text-crema hover:bg-aji-oscuro",
  accent: "bg-amarillo text-cafe hover:bg-crema",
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
      prefetch={false}
      className={`inline-flex min-h-12 items-center rounded-lg px-6 font-bold ${variants[variant]}`}
    >
      {children}
    </Link>
  );
}
