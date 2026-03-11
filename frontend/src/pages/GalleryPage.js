import { useState, useRef } from "react";
import { motion, useInView, AnimatePresence } from "framer-motion";
import { Button } from "@/components/ui/button";
import { Dialog, DialogContent, DialogTitle } from "@/components/ui/dialog";
import { SectionHeader } from "@/components/shared/SectionHeader";
import { GALLERY_IMAGES } from "@/data/mockData";
import { X, ChevronLeft, ChevronRight, ZoomIn } from "lucide-react";
import * as VisuallyHidden from "@radix-ui/react-visually-hidden";

const galleryCats = [
  { id: "all", label: "Toutes" },
  { id: "boutique", label: "Boutique" },
  { id: "produits", label: "Produits" },
  { id: "ambiance", label: "Ambiance" },
];

export default function GalleryPage() {
  const [activeFilter, setActiveFilter] = useState("all");
  const [selectedImage, setSelectedImage] = useState(null);

  const filtered = activeFilter === "all"
    ? GALLERY_IMAGES
    : GALLERY_IMAGES.filter((img) => img.category === activeFilter);

  const currentIndex = selectedImage
    ? filtered.findIndex((img) => img.id === selectedImage.id)
    : -1;

  const goNext = () => {
    if (currentIndex < filtered.length - 1) {
      setSelectedImage(filtered[currentIndex + 1]);
    }
  };

  const goPrev = () => {
    if (currentIndex > 0) {
      setSelectedImage(filtered[currentIndex - 1]);
    }
  };

  return (
    <div className="py-12 md:py-20">
      <div className="max-w-7xl mx-auto px-4 sm:px-6">
        <SectionHeader
          title="Notre Galerie"
          subtitle="Découvrez l'ambiance chaleureuse du Marché de Tino en images."
        />

        {/* Filters */}
        <div className="flex flex-wrap justify-center gap-2 mb-10">
          {galleryCats.map((cat) => (
            <Button
              key={cat.id}
              variant={activeFilter === cat.id ? "default" : "outline"}
              size="sm"
              onClick={() => setActiveFilter(cat.id)}
              className="font-body"
            >
              {cat.label}
            </Button>
          ))}
        </div>

        {/* Gallery grid */}
        <AnimatePresence mode="wait">
          <motion.div
            key={activeFilter}
            initial={{ opacity: 0, y: 12 }}
            animate={{ opacity: 1, y: 0 }}
            exit={{ opacity: 0, y: -12 }}
            transition={{ duration: 0.3 }}
            className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-4"
          >
            {filtered.map((image, i) => (
              <motion.div
                key={image.id}
                initial={{ opacity: 0, scale: 0.95 }}
                animate={{ opacity: 1, scale: 1 }}
                transition={{ delay: i * 0.04, duration: 0.3 }}
                className="group relative aspect-square rounded-xl overflow-hidden cursor-pointer shadow-card hover:shadow-card-hover transition-shadow duration-300"
                onClick={() => setSelectedImage(image)}
              >
                <img
                  src={image.src}
                  alt={image.alt}
                  className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  loading="lazy"
                />
                <div className="absolute inset-0 bg-accent/0 group-hover:bg-accent/30 transition-colors duration-300 flex items-center justify-center">
                  <ZoomIn className="w-6 h-6 text-accent-foreground opacity-0 group-hover:opacity-100 transition-opacity duration-300" />
                </div>
              </motion.div>
            ))}
          </motion.div>
        </AnimatePresence>

        {/* Lightbox dialog */}
        <Dialog open={!!selectedImage} onOpenChange={() => setSelectedImage(null)}>
          <DialogContent className="max-w-4xl p-0 bg-accent border-none overflow-hidden">
            <VisuallyHidden.Root>
              <DialogTitle>Image de la galerie</DialogTitle>
            </VisuallyHidden.Root>
            {selectedImage && (
              <div className="relative">
                <img
                  src={selectedImage.src.replace('w=600', 'w=1200').replace('h=500', 'h=800').replace('h=400', 'h=600')}
                  alt={selectedImage.alt}
                  className="w-full max-h-[80vh] object-contain"
                />
                <p className="absolute bottom-0 left-0 right-0 p-4 bg-accent/80 text-accent-foreground text-sm font-body">
                  {selectedImage.alt}
                </p>
                {/* Navigation */}
                {currentIndex > 0 && (
                  <button
                    onClick={goPrev}
                    className="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-accent/60 text-accent-foreground flex items-center justify-center hover:bg-accent/80 transition-colors"
                  >
                    <ChevronLeft className="w-5 h-5" />
                  </button>
                )}
                {currentIndex < filtered.length - 1 && (
                  <button
                    onClick={goNext}
                    className="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-accent/60 text-accent-foreground flex items-center justify-center hover:bg-accent/80 transition-colors"
                  >
                    <ChevronRight className="w-5 h-5" />
                  </button>
                )}
              </div>
            )}
          </DialogContent>
        </Dialog>
      </div>
    </div>
  );
}
