// emailService.js
import { createTransport } from 'nodemailer';

const transporter = createTransport({
  service: 'gmail', // use your email service
  auth: {
    user: 'your-email@gmail.com',
    pass: 'your-email-password',
  },
});

const sendWelcomeEmail = (userEmail) => {
  const mailOptions = {
    from: 'your-email@gmail.com',
    to: userEmail,
    subject: 'Welcome to Our Service',
    text: 'Thank you for creating an account with us!',
  };

  transporter.sendMail(mailOptions, (error, info) => {
    if (error) {
      return console.log(error);
    }
    console.log('Email sent: ' + info.response);
  });
};

export default sendWelcomeEmail;
