import logo from "@/assets/jia-logo.jpg.asset.json";

export function Logo({ className = "h-10" }: { className?: string }) {
  return (
    <img
      src={logo.url}
      alt="JIA Digital — Joel in Action"
      className={`${className} w-auto rounded-md object-contain`}
    />
  );
}
