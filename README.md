# QRIS Quick Access

**Project Type:** PRD Only  
**Product:** Web Application Prototype  
**Status:** Local prototype in progress  
**Framework:** Next.js  
**Language:** TypeScript  
**Styling:** Tailwind CSS

## 1. Product Overview

QRIS Quick Access is an independent web application prototype that explores direct access to a QRIS scanner from a banking-style login screen.

The project is based on a UX research case study of the SeaBank application. The proposed interface places a clearly visible QRIS access button on the login page so users can open the scanner prototype without entering a PIN or logging in.

This project is an educational prototype. It is not an official SeaBank application and is not connected to SeaBank systems.

## 2. Background

Initial interviews with three respondents identified different experiences when accessing QRIS. One respondent considered the process inconvenient because login was required before finding QRIS. Another respondent found the feature relatively understandable but needed time to become familiar with its location. A further respondent suggested making QRIS easier to access, including from the login page.

The findings are exploratory and based on three respondents. They are not assumed to represent all SeaBank users.

## 3. Problem Statement

In the observed SeaBank flow, users must log in before they can find and access QRIS from within the application. This adds steps before users can begin scanning a QRIS code.

## 4. Product Goals

1. Provide a clearly visible QRIS access button on the login page.
2. Allow users to open the QRIS scanner prototype directly without logging in.
3. Make the path from the login page to the scanner simple and understandable.
4. Provide clear feedback during the scanning simulation.
5. Demonstrate the proposed access-flow change without processing real payments.

## 5. Target Users

The target users are people who use digital banking applications and have experience or interest in making payments using QRIS.

The initial research involved three respondents. Their experiences are not assumed to represent all SeaBank users.

## 6. User Needs

- Access the QRIS scanner from the login page.
- Open the scanner without entering a PIN or logging in.
- Recognize the QRIS access button easily.
- Follow a simple flow to use the scanner prototype.
- Receive clear feedback after a simulated scan.

## 7. Functional Requirements

| ID | Requirement | Description |
|---|---|---|
| FR-01 | Login Page | Display a banking-style login page with a clearly visible QRIS access button. |
| FR-02 | Direct QRIS Access | Selecting the QRIS button opens the scanner page without requiring login or PIN entry. |
| FR-03 | QRIS Scanner | Display a QRIS scanner interface prototype. |
| FR-04 | Scan Simulation | Allow the user to simulate finding a QRIS code without using a real camera. |
| FR-05 | Scan Feedback | Display sample merchant and amount information after the simulated scan. |
| FR-06 | Transaction Result | Display a simulated result page. No payment or transfer is performed. |
| FR-07 | Navigation | Allow the user to return to the login page from the scanner or result page. |

## 8. UX Requirements

| ID | Requirement | Priority |
|---|---|---|
| UX-01 | QRIS access must be clearly visible on the login page. | Must Have |
| UX-02 | The QRIS button must be easy to recognize and understand. | Must Have |
| UX-03 | Selecting Buka QRIS must open the scanner directly without login. | Must Have |
| UX-04 | The login page should use a clean, mobile-oriented layout based on the supplied visual reference. | Should Have |
| UX-05 | Scanning instructions and feedback must use clear language. | Should Have |
| UX-06 | The simulated result must clearly state that it is not a real payment. | Must Have |

## 9. User Stories

1. As a digital banking user, I want to access QRIS from the login page, so that I can open the scanner more quickly.
2. As a user, I want to open the scanner without entering my PIN, so that I do not need to log in just to reach the scanning interface.
3. As a user, I want to see a clearly recognizable QRIS button, so that I can identify the feature easily.
4. As a user, I want to receive clear feedback after a simulated scan, so that I understand what the prototype has detected.
5. As a user, I want to see an explicit simulated transaction result, so that I do not mistake the prototype for a real payment.

## 10. Main User Flow

1. User opens QRIS Quick Access.
2. The application displays the login page.
3. The user selects Buka QRIS.
4. The application opens the QRIS scanner prototype directly, without login or PIN entry.
5. The user selects Simulasikan Pemindaian.
6. The application displays sample QRIS merchant and amount information.
7. The user selects Lanjutkan.
8. The application displays a simulated result page.
9. The user can return to the login page.

## 11. Scope

### In Scope

- Mobile-oriented login page prototype.
- QRIS access button on the login page.
- Direct navigation to the scanner without login.
- QRIS scanner interface simulation.
- Simulated scan interaction.
- Sample merchant and amount display.
- Simulated result page.
- Navigation between prototype pages.

### Out of Scope

- Real SeaBank account authentication.
- Real banking account integration.
- Real camera-based QRIS scanning.
- Real QRIS payment processing or settlement.
- Real customer or financial data.
- Actual payment transfers.
- Production banking security infrastructure.

## 12. Success Criteria

The prototype will be considered functionally complete when:

1. The login page displays a clearly visible Buka QRIS button.
2. Selecting Buka QRIS opens the scanner without requiring login or PIN entry.
3. The user can complete the scan simulation.
4. Sample merchant and amount information is displayed.
5. The result page clearly identifies the outcome as a simulation.
6. The user can return to the login page.

## 13. Technology Stack

- Next.js
- React
- TypeScript
- Tailwind CSS
- Git and GitHub
- Vercel for deployment

## 14. Research Basis and Limitations

This product concept is based on an initial UX research activity involving three respondents, supported by the project's user research, persona, user journey, and requirements mapping.

The findings are exploratory and should not be generalized to all SeaBank users. The direct scanner access is a proposed prototype concept, not a statement about SeaBank's actual features or security policy.

The scanner and transaction result are simulations. The prototype does not access a real camera, authenticate a bank account, or process payments. A real payment product would require an appropriate secure authorization and payment flow.

## 15. Project Status

Current status: Initial local prototype pages have been created and the login-to-scanner flow has been adjusted to allow direct QRIS access without login. The source code has not yet been verified as committed to this repository, and deployment has not been verified.

Next steps:
- Review and test the login, scanner, and result pages.
- Add and verify the application source code in this repository.
- Update this changelog as implementation progresses.
- Test the main user flow.
- Deploy the application.
