import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import { BookOpen, Sparkles } from "lucide-react";
import { Link } from "react-router-dom";

export const ProductCard = ({ product, showRecipeLink = false }) => {
  const categoryLabels = {
    africain: "Africain",
    antillais: "Antillais",
    maghrebin: "Maghrébin",
    local: "Local",
    vetement: "Vêtement",
  };

  const categoryColors = {
    africain: "bg-primary/10 text-primary border-primary/20",
    antillais: "bg-secondary/10 text-secondary border-secondary/20",
    maghrebin: "bg-warning/10 text-warning border-warning/20",
    local: "bg-muted text-muted-foreground border-border",
    vetement: "bg-chart-4/10 text-foreground border-chart-4/20",
  };

  return (
    <Card className="group overflow-hidden border-border/50 shadow-card hover:shadow-card-hover transition-shadow duration-300 flex flex-col h-full">
      {/* Image */}
      <div className="relative overflow-hidden aspect-[4/3]">
        <img
          src={product.image}
          alt={product.name}
          className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
          loading="lazy"
        />
        <div className="absolute top-3 left-3 flex items-center gap-2">
          <Badge
            variant="outline"
            className={`text-[11px] font-body font-medium backdrop-blur-sm bg-background/80 ${categoryColors[product.category]}`}
          >
            {categoryLabels[product.category]}
          </Badge>
          {product.isNew && (
            <Badge className="text-[11px] font-body bg-secondary text-secondary-foreground border-transparent">
              <Sparkles className="w-3 h-3 mr-1" />
              Nouveau
            </Badge>
          )}
        </div>
      </div>

      {/* Content */}
      <CardContent className="p-4 flex flex-col flex-1">
        <h3 className="font-heading text-base font-semibold text-foreground leading-snug">
          {product.name}
        </h3>
        <p className="mt-1.5 text-sm font-body text-muted-foreground leading-relaxed line-clamp-2">
          {product.description}
        </p>
        {showRecipeLink && product.hasRecipe && (
          <div className="mt-auto pt-3">
            <Link to="/recettes">
              <Button variant="ghost" size="sm" className="text-primary hover:text-primary hover:bg-primary/8 px-0">
                <BookOpen className="w-3.5 h-3.5" />
                Voir la recette
              </Button>
            </Link>
          </div>
        )}
      </CardContent>
    </Card>
  );
};
