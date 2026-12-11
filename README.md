# QRIS Quick Access

**Project Type:** PRD Only  
**Product:** Web Application Prototype  
**Status:** Planning and Requirements Definition  
**Framework:** Next.js  
**Language:** TypeScript  
**Styling:** Tailwind CSS

## 1. Product Overview

QRIS Quick Access is a web application prototype designed to explore a more practical way for users to start the QRIS payment process.

The project is based on a UX research case study of the SeaBank application. The proposed solution is to provide a QRIS access button on the login page while maintaining user authentication before the QRIS scanner can be accessed.

This project is an independent educational prototype. It is not an official SeaBank application and is not connected to SeaBank systems.

## 2. Background

Initial interviews with three respondents identified different experiences when accessing QRIS. One respondent considered the process inconvenient because login was required before finding QRIS. Another respondent found the feature relatively understandable but needed time to become familiar with its location. A further respondent suggested making QRIS easier to access, including from the login page.

The research indicates an opportunity to improve the initial access flow to QRIS, particularly for users who want to start a payment quickly.

## 3. Problem Statement

Users cannot start accessing QRIS directly from the login page in the observed SeaBank flow. They must log in first and then find the QRIS menu on the home page. This adds steps before users can begin a QRIS payment.

## 4. Product Goals

1. Provide a clearly visible QRIS access button on the login page.
2. Make the initial QRIS access flow easier to understand.
3. Reduce unnecessary navigation before reaching the QRIS scanner.
4. Maintain authentication before the scanner is accessible.
5. Present clear feedback during the QRIS simulation.

## 5. Target Users

The target users are people who use digital banking applications and have experience or interest in making payments using QRIS.

The initial research involved three respondents. Their experiences are not assumed to represent all SeaBank users.

## 6. User Needs

- Access QRIS from the login page.
- Recognize the QRIS access button easily.
- Follow a simple flow to reach the scanner.
- Understand the steps through clear instructions.
- Complete authentication before accessing the scanner.
- Receive clear feedback after a simulated payment.

## 7. Functional Requirements

| ID | Requirement | Description |
|---|---|---|
| FR-01 | Login Page | The application displays a login page with a QRIS access button. |
| FR-02 | QRIS Entry | Selecting the QRIS button starts the QRIS access flow. |
| FR-03 | Authentication | The user must complete a simulated authentication step before accessing the scanner. |
| FR-04 | QRIS Scanner | After successful simulated authentication, the application displays a QRIS scanner prototype. |
| FR-05 | Scan Simulation | The user can interact with a simulated QRIS scanning flow without using a real camera. |
| FR-06 | Transaction Result | The application displays a simulated transaction result, such as success or failure. |

## 8. UX Requirements

| ID | Requirement | Priority |
|---|---|---|
| UX-01 | QRIS access must be clearly visible on the login page. | Must Have |
| UX-02 | The QRIS button must be easy to recognize. | Must Have |
| UX-03 | The flow from login page to scanner must be simple and understandable. | Must Have |
| UX-04 | Instructions must use clear and understandable language. | Should Have |
| UX-05 | Authentication must remain required before scanner access. | Must Have |
| UX-06 | Simulated transaction results must be clearly presented. | Should Have |

## 9. User Stories

1. As a digital banking user, I want to access QRIS from the login page, so that I can start the QRIS process more easily.
2. As a user, I want to see a clearly visible QRIS button, so that I can recognize the access quickly.
3. As a user, I want to complete authentication before accessing the scanner, so that the process maintains an authentication step.
4. As a new user, I want to receive simple instructions, so that I can understand how to use the QRIS flow.
5. As a user, I want to see a clear transaction result, so that I know the outcome of the simulation.

## 10. Main User Flow

1. User opens QRIS Quick Access.
2. The application displays the login page.
3. The user selects the QRIS access button.
4. The application displays the authentication screen.
5. The user completes the authentication simulation.
6. The application displays the QRIS scanner prototype.
7. The user performs the scanning simulation.
8. The application displays a simulated transaction result.

## 11. Scope

### In Scope

- Login page prototype.
- QRIS access button on the login page.
- Simulated authentication.
- QRIS scanner interface simulation.
- Simulated scanning interaction.
- Simulated transaction result.
- Responsive web interface.

### Out of Scope

- Real SeaBank account authentication.
- Real banking account integration.
- Real QRIS payment processing or settlement.
- Real customer or financial data.
- Production banking security infrastructure.
- Actual payment transfers.

## 12. Success Criteria

The prototype will be considered functionally complete when:

1. The QRIS access button is visible on the login page.
2. Selecting the button opens the authentication flow.
3. The scanner cannot be accessed before simulated authentication succeeds.
4. The scanner simulation can be completed through the interface.
5. A simulated transaction result is displayed clearly.
6. The web application can be accessed through a deployment URL.

## 13. Technology Stack

- Next.js
- React
- TypeScript
- Tailwind CSS
- Git and GitHub
- Vercel for deployment

## 14. Research Basis and Limitations

This product concept is based on an initial UX research activity involving three respondents, supported by the project's user research, persona, user journey, and requirements mapping.

The findings are exploratory and should not be generalized to all SeaBank users. The application is a prototype for educational purposes and does not represent the actual implementation or policies of SeaBank.

## 15. Project Status

Current status: Product requirements defined.

Next steps:
- Create the project repository.
- Develop the web prototype.
- Record changes in `changelog.md`.
- Test the main user flow.
- Deploy the application.
