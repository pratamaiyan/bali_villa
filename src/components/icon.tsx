/**
 * Ikon PNG dari public/image/{name}.png (ikon hitam 512px). Ukuran lewat className (mis. "h-5 w-5").
 * light: untuk latar gelap (ikon dibalik jadi putih).
 */
export function Icon({ name, light = false, className = "" }: { name: string; light?: boolean; className?: string }) {
  return (
    <img
      src={`/image/${name}.png`}
      alt=""
      aria-hidden="true"
      decoding="async"
      className={`inline-block shrink-0 object-contain ${light ? "opacity-90 invert" : "opacity-80"} ${className}`}
    />
  );
}
