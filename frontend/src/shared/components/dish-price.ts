export function formatPrice(price: number | null): string {
  return price === null ? "S/ [precio]" : `S/ ${price.toFixed(2)}`;
}
