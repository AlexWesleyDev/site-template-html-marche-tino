import { useState, useRef } from "react";
import { motion, useInView } from "framer-motion";
import { Card, CardContent } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription } from "@/components/ui/dialog";
import { SectionHeader } from "@/components/shared/SectionHeader";
import { RECIPES } from "@/data/mockData";
import { Clock, ChefHat, Play, ExternalLink, ListOrdered, ShoppingBasket } from "lucide-react";

const fadeUp = {
  hidden: { opacity: 0, y: 24 },
  visible: (i = 0) => ({
    opacity: 1,
    y: 0,
    transition: { delay: i * 0.1, duration: 0.5 },
  }),
};

const AnimatedSection = ({ children, className }) => {
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true, margin: "-60px" });
  return (
    <motion.div
      ref={ref}
      initial="hidden"
      animate={isInView ? "visible" : "hidden"}
      variants={fadeUp}
      className={className}
    >
      {children}
    </motion.div>
  );
};

const difficultyColors = {
  Facile: "bg-secondary/10 text-secondary border-secondary/20",
  Moyen: "bg-warning/10 text-warning border-warning/20",
  Difficile: "bg-destructive/10 text-destructive border-destructive/20",
};

export default function RecipesPage() {
  const [selectedRecipe, setSelectedRecipe] = useState(null);

  return (
    <div className="py-12 md:py-20">
      <div className="max-w-7xl mx-auto px-4 sm:px-6">
        <SectionHeader
          title="Nos Recettes"
          subtitle="Découvrez des recettes traditionnelles à réaliser avec nos produits. De l'Afrique aux Antilles en passant par le Maghreb."
        />

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6">
          {RECIPES.map((recipe, i) => (
            <AnimatedSection key={recipe.id}>
              <motion.div custom={i} variants={fadeUp}>
                <Card
                  className="group overflow-hidden border-border/50 shadow-card hover:shadow-card-hover transition-shadow duration-300 cursor-pointer"
                  onClick={() => setSelectedRecipe(recipe)}
                >
                  <div className="grid grid-cols-1 sm:grid-cols-5">
                    <div className="sm:col-span-2 relative overflow-hidden aspect-[4/3] sm:aspect-auto">
                      <img
                        src={recipe.image}
                        alt={recipe.name}
                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        loading="lazy"
                      />
                    </div>
                    <CardContent className="sm:col-span-3 p-5 flex flex-col">
                      <div className="flex items-center gap-2 mb-2 flex-wrap">
                        <Badge variant="outline" className={`text-[11px] font-body ${difficultyColors[recipe.difficulty]}`}>
                          {recipe.difficulty}
                        </Badge>
                        <Badge variant="outline" className="text-[11px] font-body">
                          <Clock className="w-3 h-3 mr-1" />
                          {recipe.duration}
                        </Badge>
                      </div>
                      <h3 className="font-heading text-base font-semibold text-foreground leading-snug">
                        {recipe.name}
                      </h3>
                      <p className="mt-1.5 text-sm font-body text-muted-foreground">
                        Produit : <span className="text-primary font-medium">{recipe.product}</span>
                      </p>
                      <p className="mt-2 text-sm font-body text-muted-foreground line-clamp-2">
                        {recipe.ingredients.join(", ")}
                      </p>
                      <div className="mt-auto pt-3">
                        <Button variant="ghost" size="sm" className="text-primary hover:text-primary hover:bg-primary/8 px-0 gap-1">
                          <ChefHat className="w-3.5 h-3.5" />
                          Voir la recette
                        </Button>
                      </div>
                    </CardContent>
                  </div>
                </Card>
              </motion.div>
            </AnimatedSection>
          ))}
        </div>

        {/* Recipe detail dialog */}
        <Dialog open={!!selectedRecipe} onOpenChange={() => setSelectedRecipe(null)}>
          <DialogContent className="max-w-2xl max-h-[85vh] overflow-y-auto">
            {selectedRecipe && (
              <>
                <DialogHeader>
                  <div className="flex items-center gap-2 mb-2">
                    <Badge variant="outline" className={`text-xs font-body ${difficultyColors[selectedRecipe.difficulty]}`}>
                      {selectedRecipe.difficulty}
                    </Badge>
                    <Badge variant="outline" className="text-xs font-body">
                      <Clock className="w-3 h-3 mr-1" />
                      {selectedRecipe.duration}
                    </Badge>
                  </div>
                  <DialogTitle className="font-heading text-xl font-semibold">
                    {selectedRecipe.name}
                  </DialogTitle>
                  <DialogDescription className="text-sm font-body text-muted-foreground">
                    Recette à base de {selectedRecipe.product}
                  </DialogDescription>
                </DialogHeader>

                <div className="mt-4">
                  <div className="rounded-lg overflow-hidden mb-6 aspect-[16/9]">
                    <img
                      src={selectedRecipe.image.replace('w=400', 'w=800').replace('h=300', 'h=450')}
                      alt={selectedRecipe.name}
                      className="w-full h-full object-cover"
                    />
                  </div>

                  {/* Ingredients */}
                  <div className="mb-6">
                    <h4 className="font-heading text-base font-semibold text-foreground flex items-center gap-2 mb-3">
                      <ShoppingBasket className="w-4 h-4 text-primary" />
                      Ingrédients
                    </h4>
                    <ul className="space-y-2">
                      {selectedRecipe.ingredients.map((ing, idx) => (
                        <li key={idx} className="flex items-center gap-2 text-sm font-body text-muted-foreground">
                          <div className="w-1.5 h-1.5 rounded-full bg-primary shrink-0" />
                          {ing}
                        </li>
                      ))}
                    </ul>
                  </div>

                  {/* Steps */}
                  <div className="mb-6">
                    <h4 className="font-heading text-base font-semibold text-foreground flex items-center gap-2 mb-3">
                      <ListOrdered className="w-4 h-4 text-secondary" />
                      Préparation
                    </h4>
                    <ol className="space-y-3">
                      {selectedRecipe.steps.map((step, idx) => (
                        <li key={idx} className="flex gap-3 text-sm font-body text-muted-foreground">
                          <span className="w-6 h-6 rounded-full bg-primary/10 text-primary text-xs font-semibold flex items-center justify-center shrink-0">
                            {idx + 1}
                          </span>
                          <span className="pt-0.5">{step}</span>
                        </li>
                      ))}
                    </ol>
                  </div>

                  {/* Video link */}
                  <a
                    href={selectedRecipe.videoUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="block"
                  >
                    <Button variant="warmOutline" size="lg" className="w-full gap-2">
                      <Play className="w-4 h-4" />
                      Voir la vidéo
                      <ExternalLink className="w-3.5 h-3.5" />
                    </Button>
                  </a>
                </div>
              </>
            )}
          </DialogContent>
        </Dialog>
      </div>
    </div>
  );
}
