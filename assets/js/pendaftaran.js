(() => {
  const form = document.querySelector('[data-registration-wizard]');
  if (!(form instanceof HTMLFormElement)) return;

  const steps = [...form.querySelectorAll('[data-form-step]')];
  const progressBars = document.querySelector('.progress-bars');
  const progressItems = [...(progressBars?.querySelectorAll('.progress-bar') || [])];
  const progressCount = document.querySelector('[data-progress-count]');
  const progressLabel = document.querySelector('[data-progress-label]');
  const previousButton = form.querySelector('[data-previous]');
  const nextButton = form.querySelector('[data-next]');
  const submitButton = form.querySelector('[data-submit]');
  let currentStep = 0;

  if (
    steps.length !== 3 ||
    !progressBars ||
    !progressCount ||
    !progressLabel ||
    !previousButton ||
    !nextButton ||
    !submitButton
  ) {
    return;
  }

  const updateSummary = () => {
    form.querySelectorAll('[data-summary-value]').forEach(output => {
      const field = form.elements.namedItem(output.dataset.summaryValue);
      output.textContent =
        field instanceof HTMLInputElement && field.value.trim()
          ? field.value.trim()
          : '-';
    });
  };

  const setStep = index => {
    currentStep = index;
    steps.forEach((step, stepIndex) => {
      step.hidden = stepIndex !== currentStep;
    });

    progressItems.forEach((item, stepIndex) => {
      item.classList.toggle('current', stepIndex === currentStep);
      item.classList.toggle('completed', stepIndex < currentStep);

      if (stepIndex === currentStep) {
        item.setAttribute('aria-current', 'step');
      } else {
        item.removeAttribute('aria-current');
      }
    });

    progressBars.setAttribute('aria-label', `Langkah ${currentStep + 1} dari ${steps.length}`);
    progressCount.textContent = `Langkah ${currentStep + 1} dari ${steps.length}`;
    progressLabel.textContent = steps[currentStep].dataset.stepLabel;
    previousButton.hidden = currentStep === 0;
    nextButton.hidden = currentStep === steps.length - 1;
    submitButton.hidden = currentStep !== steps.length - 1;

    if (currentStep === steps.length - 1) {
      updateSummary();
    }
  };

  const validateCurrentStep = () => {
    const fields = steps[currentStep].querySelectorAll('input, select, textarea');

    for (const field of fields) {
      if (!field.checkValidity()) {
        field.reportValidity();
        return false;
      }
    }

    return true;
  };

  nextButton.addEventListener('click', () => {
    if (validateCurrentStep()) {
      setStep(currentStep + 1);
    }
  });

  previousButton.addEventListener('click', () => {
    setStep(Math.max(0, currentStep - 1));
  });

  form.addEventListener('submit', event => {
    if (currentStep !== steps.length - 1 || !validateCurrentStep()) {
      event.preventDefault();
    }
  });

  setStep(0);
})();
