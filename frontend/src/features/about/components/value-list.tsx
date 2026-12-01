import { BadgeCheck, ChefHat, HandHeart, Sprout, Users } from "lucide-react";

const icons = [ChefHat, BadgeCheck, Sprout, HandHeart, Users];

export function ValueList({ values }: { values: string[] }) {
  return (
    <section aria-labelledby="valores" className="mx-auto flex max-w-6xl flex-col gap-8 px-[6%] py-16">
      <h2 id="valores" className="text-center text-4xl">
        Nuestros valores
      </h2>
      <ul className="flex flex-wrap justify-center gap-4">
        {values.map((value, index) => {
          const Icon = icons[index % icons.length];

          return (
            <li key={value} className="flex w-44 flex-col items-center gap-4 rounded-[2rem] bg-white p-5 text-center shadow-suave">
              <span className="flex size-16 items-center justify-center rounded-full bg-arena text-aji">
                <Icon aria-hidden="true" className="size-8" />
              </span>
              <span className="font-bold">{value}</span>
            </li>
          );
        })}
      </ul>
    </section>
  );
}
