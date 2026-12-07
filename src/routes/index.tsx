import { createFileRoute, Link } from "@tanstack/react-router";
import { useSuspenseQuery } from "@tanstack/react-query";
import { useState, type CSSProperties } from "react";
import { Pause, Play, ArrowUpRight } from "lucide-react";
import { Logo } from "@/components/Logo";
import { projectsQuery, splitRings, type Project } from "@/lib/projects";

export const Route = createFileRoute("/")({
  head: () => ({
    meta: [
      { title: "JIA Digital — Selected Work" },
      { name: "description", content: "Explore JIA Digital projects in an interactive rotating showcase." },
      { property: "og:title", content: "JIA Digital — Selected Work" },
      { property: "og:description", content: "Explore JIA Digital projects in an interactive rotating showcase." },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
  }),
  loader: ({ context }) => context.queryClient.ensureQueryData(projectsQuery),
  component: Index,
});

function Ring({
  items, radius, size, direction, speed, paused, activeId, onPick,
}: {
  items: Project[]; radius: number; size: number; direction: "cw" | "ccw"; speed: number;
  paused: boolean; activeId: string | undefined; onPick: (p: Project) => void;
}) {
  const spin = direction === "cw" ? "orbit-cw" : "orbit-ccw";
  const counter = direction === "cw" ? "orbit-ccw" : "orbit-cw";
  const pause = paused ? "orbit-paused" : "";
  return (
    <div
      className={`pointer-events-none absolute inset-0 ${spin} ${pause}`}
      style={{ "--orbit-speed": `${speed}s` } as CSSProperties}
    >
      <div
        className="absolute rounded-full border border-border"
        style={{ inset: `calc(50% - var(--s) * ${radius})` }}
      />
      {items.map((p, i) => {
        const angle = (360 / items.length) * i;
        const active = p.id === activeId;
        return (
          <div
            key={p.id}
            className="absolute left-1/2 top-1/2"
            style={{ transform: `rotate(${angle}deg) translateX(calc(var(--s) * ${radius})) rotate(${-angle}deg)` }}
          >
            <div className={`${counter} ${pause}`} style={{ "--orbit-speed": `${speed}s` } as CSSProperties}>
              <button
                type="button"
                aria-label={`Show ${p.title}`}
                onMouseEnter={() => onPick(p)}
                onFocus={() => onPick(p)}
                onClick={() => onPick(p)}
                className={`pointer-events-auto block -translate-x-1/2 -translate-y-1/2 overflow-hidden rounded-full border-2 bg-card transition duration-300 hover:scale-110 ${
                  active ? "scale-110 border-primary shadow-glow" : "border-border"
                }`}
                style={{ width: `calc(var(--s) * ${size})`, height: `calc(var(--s) * ${size})` }}
              >
                {p.image_url ? (
                  <img src={p.image_url} alt="" loading="lazy" className="h-full w-full object-cover" />
                ) : (
                  <span className="grid h-full w-full place-items-center font-display text-lg">{p.title.slice(0, 1)}</span>
                )}
              </button>
            </div>
          </div>
        );
      })}
    </div>
  );
}

function Index() {
  const { data: projects } = useSuspenseQuery(projectsQuery);
  const [active, setActive] = useState<Project | undefined>(projects[0]);
  const [hovering, setHovering] = useState(false);
  const [stopped, setStopped] = useState(false);
  const { outer, inner } = splitRings(projects);
  const paused = stopped || hovering;

  return (
    <div className="relative min-h-screen overflow-hidden bg-background">
      <div className="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,color-mix(in_oklab,var(--primary)_12%,transparent),transparent_60%)]" />
      <header className="relative z-10 flex items-center justify-between px-6 py-5 md:px-10">
        <Logo className="h-12" />
        <a href="mailto:hello@joelinaction.tech" className="rounded-full border border-primary px-5 py-2 text-sm text-primary transition hover:bg-primary hover:text-primary-foreground">
          Contact
        </a>
      </header>

      <main className="relative z-10 grid gap-8 px-6 pb-12 md:px-10 lg:grid-cols-[300px_minmax(0,1fr)] lg:items-center">
        <section className="max-w-sm">
          <p className="text-xs uppercase tracking-[0.3em] text-primary">JIA Digital · Portfolio</p>
          <h1 className="mt-4 font-display text-5xl leading-none md:text-6xl">
            Ideas in <span className="italic text-primary">action.</span>
          </h1>
          <p className="mt-5 text-sm leading-relaxed text-muted-foreground">
            Websites, brands and digital products. Hover or tap any project on the rings to see it up close.
          </p>
          <button
            type="button"
            onClick={() => setStopped((s) => !s)}
            className="mt-6 inline-flex items-center gap-2 rounded-full border border-border px-4 py-2 text-xs text-muted-foreground transition hover:text-foreground"
          >
            {stopped ? <Play className="h-3.5 w-3.5" /> : <Pause className="h-3.5 w-3.5" />}
            {stopped ? "Resume rotation" : "Pause rotation"}
          </button>
        </section>

        <section
          aria-label="Projects"
          className="relative mx-auto aspect-square"
          style={{ "--s": "min(92vw, 780px)", width: "var(--s)" } as CSSProperties}
          onMouseEnter={() => setHovering(true)}
          onMouseLeave={() => setHovering(false)}
        >
          <Ring items={outer} radius={0.43} size={0.13} direction="cw" speed={70} paused={paused} activeId={active?.id} onPick={setActive} />
          <Ring items={inner} radius={0.29} size={0.09} direction="ccw" speed={50} paused={paused} activeId={active?.id} onPick={setActive} />

          {active && (
            <article
              key={active.id}
              className="absolute left-1/2 top-1/2 flex -translate-x-1/2 -translate-y-1/2 flex-col overflow-hidden rounded-full border border-primary bg-card text-center shadow-glow animate-in fade-in zoom-in-95 duration-300"
              style={{ width: "calc(var(--s) * 0.44)", height: "calc(var(--s) * 0.44)" }}
            >
              <div className="relative h-[38%] shrink-0">
                {active.image_url && <img src={active.image_url} alt={active.title} className="h-full w-full object-cover" />}
                <div className="absolute inset-0 bg-linear-to-b from-transparent to-card" />
              </div>
              <div className="flex min-h-0 flex-1 flex-col items-center px-[12%] pb-[8%]">
                <h2 className="font-display text-[clamp(1.1rem,3.4vw,2rem)] leading-tight">{active.title}</h2>
                <p className="text-[clamp(0.6rem,1.4vw,0.8rem)] text-muted-foreground">
                  {active.category} · {active.year}
                </p>
                <div className="mt-1.5 hidden flex-wrap justify-center gap-1 sm:flex">
                  {active.tags.map((t) => (
                    <span key={t} className="rounded-full border border-primary/40 px-2 py-0.5 text-[0.65rem] text-primary">{t}</span>
                  ))}
                </div>
                <p className="mt-2 line-clamp-3 hidden text-xs leading-relaxed text-muted-foreground sm:block">{active.description}</p>
                {active.link && (
                  <a href={active.link} target="_blank" rel="noreferrer" className="mt-auto inline-flex items-center gap-1 rounded-full border border-primary px-3 py-1 text-[clamp(0.6rem,1.3vw,0.8rem)] text-primary transition hover:bg-primary hover:text-primary-foreground">
                    View project <ArrowUpRight className="h-3 w-3" />
                  </a>
                )}
              </div>
            </article>
          )}
        </section>
      </main>

      <footer className="relative z-10 flex justify-between px-6 pb-6 text-xs text-muted-foreground md:px-10">
        <span>© JIA Digital · joelinaction.tech</span>
        <Link to="/admin" className="hover:text-foreground">Admin</Link>
      </footer>
    </div>
  );
}
