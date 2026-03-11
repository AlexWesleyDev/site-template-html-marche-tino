import { useState, useRef } from "react";
import { motion, useInView } from "framer-motion";
import { Card, CardContent } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription } from "@/components/ui/dialog";
import { SectionHeader } from "@/components/shared/SectionHeader";
import { NEWS } from "@/data/mockData";
import { Calendar, ChevronRight, X } from "lucide-react";

const fadeUp = {
  hidden: { opacity: 0, y: 24 },
  visible: (i = 0) => ({
    opacity: 1,
    y: 0,
    transition: { delay: i * 0.08, duration: 0.5 },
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

const tagColors = {
  Arrivage: "bg-primary text-primary-foreground",
  Promotion: "bg-secondary text-secondary-foreground",
  Événement: "bg-warning text-warning-foreground",
  Nouveau: "bg-chart-4/80 text-accent-foreground",
  Local: "bg-muted text-foreground",
};

export default function NewsPage() {
  const [selectedArticle, setSelectedArticle] = useState(null);

  const sortedNews = [...NEWS].sort(
    (a, b) => new Date(b.date) - new Date(a.date)
  );

  return (
    <div className="py-12 md:py-20">
      <div className="max-w-7xl mx-auto px-4 sm:px-6">
        <SectionHeader
          title="Actualités & Promotions"
          subtitle="Restez informé de nos dernières nouveautés, arrivages et événements."
        />

        {/* Featured article */}
        {sortedNews.length > 0 && (
          <AnimatedSection className="mb-12">
            <Card
              className="overflow-hidden border-border/50 shadow-card hover:shadow-card-hover transition-shadow duration-300 cursor-pointer"
              onClick={() => setSelectedArticle(sortedNews[0])}
            >
              <div className="grid grid-cols-1 lg:grid-cols-2">
                <div className="relative aspect-[16/10] lg:aspect-auto overflow-hidden">
                  <img
                    src={sortedNews[0].image}
                    alt={sortedNews[0].title}
                    className="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                  />
                  <div className="absolute top-4 left-4">
                    <Badge className={`font-body text-xs border-transparent ${tagColors[sortedNews[0].tag] || "bg-muted text-foreground"}`}>
                      {sortedNews[0].tag}
                    </Badge>
                  </div>
                </div>
                <CardContent className="p-6 lg:p-10 flex flex-col justify-center">
                  <div className="flex items-center gap-2 mb-3">
                    <Calendar className="w-4 h-4 text-muted-foreground" />
                    <time className="text-sm font-body text-muted-foreground">
                      {new Date(sortedNews[0].date).toLocaleDateString("fr-FR", {
                        day: "numeric",
                        month: "long",
                        year: "numeric",
                      })}
                    </time>
                  </div>
                  <h3 className="font-heading text-xl sm:text-2xl font-semibold text-foreground leading-snug">
                    {sortedNews[0].title}
                  </h3>
                  <p className="mt-3 text-sm sm:text-base font-body text-muted-foreground leading-relaxed">
                    {sortedNews[0].excerpt}
                  </p>
                  <div className="mt-5">
                    <Button variant="outline" size="sm" className="gap-1">
                      Lire l'article
                      <ChevronRight className="w-3.5 h-3.5" />
                    </Button>
                  </div>
                </CardContent>
              </div>
            </Card>
          </AnimatedSection>
        )}

        {/* Other articles */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
          {sortedNews.slice(1).map((article, i) => (
            <AnimatedSection key={article.id}>
              <motion.div custom={i} variants={fadeUp}>
                <Card
                  className="group overflow-hidden border-border/50 shadow-card hover:shadow-card-hover transition-shadow duration-300 cursor-pointer flex flex-col h-full"
                  onClick={() => setSelectedArticle(article)}
                >
                  <div className="relative overflow-hidden aspect-[16/10]">
                    <img
                      src={article.image}
                      alt={article.title}
                      className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                      loading="lazy"
                    />
                    <div className="absolute top-3 left-3">
                      <Badge className={`font-body text-[11px] border-transparent ${tagColors[article.tag] || "bg-muted text-foreground"}`}>
                        {article.tag}
                      </Badge>
                    </div>
                  </div>
                  <CardContent className="p-5 flex flex-col flex-1">
                    <div className="flex items-center gap-2 mb-2">
                      <Calendar className="w-3.5 h-3.5 text-muted-foreground" />
                      <time className="text-xs font-body text-muted-foreground">
                        {new Date(article.date).toLocaleDateString("fr-FR", {
                          day: "numeric",
                          month: "long",
                          year: "numeric",
                        })}
                      </time>
                    </div>
                    <h3 className="font-heading text-base font-semibold text-foreground leading-snug">
                      {article.title}
                    </h3>
                    <p className="mt-2 text-sm font-body text-muted-foreground leading-relaxed line-clamp-2">
                      {article.excerpt}
                    </p>
                    <div className="mt-auto pt-3">
                      <span className="inline-flex items-center gap-1 text-sm font-body font-medium text-primary hover:text-primary/80 transition-colors">
                        Lire la suite
                        <ChevronRight className="w-3.5 h-3.5" />
                      </span>
                    </div>
                  </CardContent>
                </Card>
              </motion.div>
            </AnimatedSection>
          ))}
        </div>

        {/* Article dialog */}
        <Dialog open={!!selectedArticle} onOpenChange={() => setSelectedArticle(null)}>
          <DialogContent className="max-w-2xl">
            {selectedArticle && (
              <>
                <DialogHeader>
                  <div className="flex items-center gap-2 mb-2">
                    <Badge className={`font-body text-xs border-transparent ${tagColors[selectedArticle.tag] || "bg-muted text-foreground"}`}>
                      {selectedArticle.tag}
                    </Badge>
                    <time className="text-xs font-body text-muted-foreground">
                      {new Date(selectedArticle.date).toLocaleDateString("fr-FR", {
                        day: "numeric",
                        month: "long",
                        year: "numeric",
                      })}
                    </time>
                  </div>
                  <DialogTitle className="font-heading text-xl font-semibold">
                    {selectedArticle.title}
                  </DialogTitle>
                </DialogHeader>
                <div className="mt-2">
                  <div className="rounded-lg overflow-hidden mb-4 aspect-[16/9]">
                    <img
                      src={selectedArticle.image}
                      alt={selectedArticle.title}
                      className="w-full h-full object-cover"
                    />
                  </div>
                  <DialogDescription className="text-sm sm:text-base font-body text-foreground leading-relaxed">
                    {selectedArticle.content}
                  </DialogDescription>
                </div>
              </>
            )}
          </DialogContent>
        </Dialog>
      </div>
    </div>
  );
}
