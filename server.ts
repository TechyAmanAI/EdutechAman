import express from "express";
import path from "path";
import { createServer as createViteServer } from "vite";
import dotenv from "dotenv";

// Load environment variables
dotenv.config();

async function startServer() {
  const app = express();
  const PORT = 3000;

  // Middleware for JSON parsing
  app.use(express.json());

  // API Route: Contact Form submission
  app.post("/api/contact", async (req, res) => {
    try {
      const { name, email, projectType, message, budget } = req.body;

      // Basic validation
      if (!name || !email || !message) {
        return res.status(400).json({
          error: "Required fields missing: name, email, and message are required."
        });
      }

      console.log(`[Contact Form Submission]`);
      console.log(`Name: ${name}`);
      console.log(`Email: ${email}`);
      console.log(`Project Type: ${projectType}`);
      console.log(`Budget Range: ${budget || "Not Specified"}`);
      console.log(`Message: ${message}`);

      const resendApiKey = process.env.RESEND_API_KEY;
      const contactEmail = process.env.CONTACT_EMAIL || "portfolio@example.com";

      if (resendApiKey && resendApiKey !== "YOUR_RESEND_API_KEY") {
        try {
          const { Resend } = await import("resend");
          const resend = new Resend(resendApiKey);

          await resend.emails.send({
            from: "Portfolio Contact <onboarding@resend.dev>",
            to: contactEmail,
            subject: `✨ New Portfolio Lead from ${name}`,
            text: `You have received a new contact submission from your portfolio website:\n\n` +
                  `Name: ${name}\n` +
                  `Email: ${email}\n` +
                  `Project Type: ${projectType || "General Query"}\n` +
                  `Budget Range: ${budget || "Not Specified"}\n\n` +
                  `Message:\n${message}\n\n` +
                  `--- End of message ---`,
          });

          return res.json({
            success: true,
            message: "Your message has been sent successfully! I will get back to you soon."
          });
        } catch (resendError: any) {
          console.error("Error dispatching email through Resend SDK:", resendError);
          return res.status(500).json({
            error: "We processed your submission, but failed to transmit the email via Resend: " + resendError.message
          });
        }
      } else {
        // Log locally & return informative success mock
        return res.json({
          success: true,
          message: "Form submitted successfully (Simulated!). Set 'RESEND_API_KEY' in your environment secrets to receive actual emails.",
          simulated: true,
          data: { name, email, projectType, budget, message }
        });
      }
    } catch (err: any) {
      console.error("Unhandle exception in API route /api/contact:", err);
      return res.status(500).json({
        error: "An unexpected error occurred while processing your request."
      });
    }
  });

  // Serve static assets and configure Vite middleware
  if (process.env.NODE_ENV !== "production") {
    const vite = await createViteServer({
      server: { middlewareMode: true },
      appType: "spa",
    });
    app.use(vite.middlewares);
  } else {
    const distPath = path.join(process.cwd(), "dist");
    app.use(express.static(distPath));
    app.get("*", (req, res) => {
      res.sendFile(path.join(distPath, "index.html"));
    });
  }

  app.listen(PORT, "0.0.0.0", () => {
    console.log(`Server listening on port ${PORT}`);
    console.log(`Mode: ${process.env.NODE_ENV || "development"}`);
  });
}

startServer();
