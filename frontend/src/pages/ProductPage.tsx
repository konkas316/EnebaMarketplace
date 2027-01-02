
import { useEffect, useState } from "react";
import { useParams, useLocation, Link } from "react-router-dom";
import { API_BASE_URL } from "../config";

type ProductPageProps = {
  addToCart: (
    offerId: string,
    game: string,
    seller: string,
    price: string
  ) => void;
};

type ApiProductRow = {
  id: string;
  title: string;
  slug: string;
  description: string;
  platform: string;
  genre: string;
  image_url: string | null;
  offer_id: string | null;
  seller: string | null;
  price: string | null;
  region: string | null;
  stock: string | null;
};

type SellerOffer = {
  id: string;
  seller: string;
  region: string;
  price: number;
  stock: number;
};

type Product = {
  title: string;
  slug: string;
  platform: string;
  description: string;
  offers: SellerOffer[];
};

function ProductPage({ addToCart }: ProductPageProps) {
  const { slug } = useParams<{ slug: string }>();
  const location = useLocation();

  // Read the selected region from the URL.
  const selectedRegion =
    new URLSearchParams(location.search).get("region") ?? "All regions";

  const [product, setProduct] = useState<Product | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    let cancelled = false;

    async function fetchProduct() {
      try {
        setLoading(true);
        setError("");
        setProduct(null);

        const response = await fetch(
          `${API_BASE_URL}/api/products.php`
        );

        if (!response.ok) {
          throw new Error("Failed to load product information.");
        }

        const data: ApiProductRow[] = await response.json();

        const productRows = data.filter((row) => row.slug === slug);

        if (productRows.length === 0) {
          if (!cancelled) setProduct(null);
          return;
        }

        const firstRow = productRows[0];

        const offers: SellerOffer[] = productRows
          .filter(
            (row) =>
              row.offer_id !== null &&
              row.seller !== null &&
              row.price !== null
          )
          .map((row) => ({
            id: row.offer_id!,
            seller: row.seller!,
            region: row.region ?? "Global",
            price: Number(row.price),
            stock: Number(row.stock ?? 0),
          }));

        const displayTitle =
          firstRow.slug === "gta-v" ? "GTA V" : firstRow.title;

        if (!cancelled) {
          setProduct({
            title: displayTitle,
            slug: firstRow.slug,
            platform: firstRow.platform,
            description: firstRow.description,
            offers,
          });
        }
      } catch (err) {
        if (!cancelled) {
          setError(
            err instanceof Error
              ? err.message
              : "Something went wrong."
          );
        }
      } finally {
        if (!cancelled) setLoading(false);
      }
    }

    fetchProduct();

    return () => {
      cancelled = true;
    };
  }, [slug]);

  if (loading) {
    return <div style={{ padding: "20px" }}>Loading product...</div>;
  }

  if (error) {
    return (
      <div style={{ padding: "20px" }}>
        <h2>Error</h2>
        <p>{error}</p>
        <Link to="/store">Return to Store</Link>
      </div>
    );
  }

  if (!product) {
    return (
      <div style={{ padding: "20px" }}>
        <h2>Product Not Found</h2>
        <Link to="/store">Return to Store</Link>
      </div>
    );
  }

  // Show only offers that have stock and match the selected region.
  const availableOffers = product.offers
    .filter(
      (offer) =>
        offer.stock > 0 &&
        (selectedRegion === "All regions" ||
          offer.region === selectedRegion)
    )
    .sort((a, b) => a.price - b.price);

  const cheapestOffer = availableOffers[0];

  return (
    <div
      style={{
        padding: "20px",
        maxWidth: "1000px",
        margin: "0 auto",
        width: "100%",
        boxSizing: "border-box",
      }}
    >
      <Link to="/store">← Back to Store</Link>

      <h1>{product.title}</h1>

      <p>
        <strong>Platform:</strong> {product.platform}
      </p>

      <p>
        <strong>Selected region:</strong> {selectedRegion}
      </p>

      <p style={{ marginBottom: "30px" }}>
        {product.description}
      </p>

      <h2 style={{ marginBottom: "18px" }}>Available Offers</h2>

      {availableOffers.length > 0 ? (
        <div
          style={{
            display: "flex",
            flexDirection: "column",
            gap: "12px",
            textAlign: "left",
          }}
        >
          {availableOffers.map((offer) => {
            const isCheapest = offer.id === cheapestOffer?.id;

            return (
              <div
                key={offer.id}
                className="offer-mobile-layout"
                style={{
                  display: "grid",
                  gridTemplateColumns: "minmax(0, 1fr) 150px 140px",
                  alignItems: "center",
                  gap: "20px",
                  padding: "18px 20px",
                  border: isCheapest
                    ? "2px solid #22a06b"
                    : "1px solid var(--border)",
                  borderRadius: "10px",
                  background: "var(--bg)",
                  boxSizing: "border-box",
                }}
              >
                {/* Seller information */}
                <div style={{ minWidth: 0 }}>
                  <h3
                    style={{
                      margin: "0 0 6px",
                      fontSize: "17px",
                      color: "var(--text-h)",
                    }}
                  >
                    {offer.seller}
                  </h3>

                  <p
                    style={{
                      fontSize: "14px",
                      color: "var(--text)",
                    }}
                  >
                    Region: {offer.region}
                  </p>
                </div>

                {/* Price information */}
                <div
                  style={{
                    textAlign: "center",
                    minWidth: 0,
                  }}
                >
                  <strong
                    style={{
                      display: "block",
                      fontSize: "20px",
                      color: "var(--text-h)",
                      whiteSpace: "nowrap",
                    }}
                  >
                    {offer.price.toFixed(2)}€
                  </strong>

                  {isCheapest && (
                    <span
                      style={{
                        display: "inline-block",
                        marginTop: "5px",
                        fontSize: "12px",
                        fontWeight: "bold",
                        color: "#168653",
                      }}
                    >
                      Cheapest offer
                    </span>
                  )}
                </div>

                {/* Add to Cart button */}
                <button
                  onClick={() =>
                    addToCart(
                      offer.id,
                      product.title,
                      offer.seller,
                      `${offer.price.toFixed(2)}€`
                    )
                  }
                  style={{
                    width: "100%",
                    padding: "11px 14px",
                    border: "none",
                    borderRadius: "6px",
                    background: "var(--accent)",
                    color: "#fff",
                    fontSize: "14px",
                    fontWeight: "bold",
                    cursor: "pointer",
                    whiteSpace: "nowrap",
                  }}
                >
                  Add to Cart
                </button>
              </div>
            );
          })}
        </div>
      ) : (
        <p>
          No offers currently available for {selectedRegion}.
        </p>
      )}

      <style>
        {`
          @media (max-width: 650px) {
            .offer-mobile-layout {
              grid-template-columns: 1fr !important;
              gap: 12px !important;
            }

            .offer-mobile-layout > div:nth-child(2) {
              text-align: left !important;
            }

            .offer-mobile-layout button {
              width: 100%;
            }
          }
        `}
      </style>
    </div>
  );
}

export default ProductPage;
