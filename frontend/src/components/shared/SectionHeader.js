import { cn } from "@/lib/utils";

export const SectionHeader = ({ title, subtitle, align = "center", className }) => {
  return (
    <div className={cn(
      "mb-10 md:mb-14",
      align === "center" && "text-center",
      align === "left" && "text-left",
      className
    )}>
      <h2 className="font-heading text-2xl sm:text-3xl lg:text-4xl font-semibold text-foreground leading-tight">
        {title}
      </h2>
      {subtitle && (
        <p className="mt-3 text-base md:text-lg font-body text-muted-foreground max-w-2xl leading-relaxed" style={align === "center" ? { margin: "0.75rem auto 0" } : {}}>
          {subtitle}
        </p>
      )}
      <div className={cn(
        "mt-4 w-16 h-1 rounded-full bg-primary",
        align === "center" && "mx-auto"
      )} />
    </div>
  );
};
