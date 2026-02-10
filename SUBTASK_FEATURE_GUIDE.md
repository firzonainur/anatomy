# Subtask Feature Guide

## 🎯 Overview
The subtask feature allows you to break down your main tasks into smaller, actionable steps. Perfect for complex anatomy learning tasks!

## ✨ Features

### 1. **Create Subtasks** ➕
Break down any task into smaller steps:
- Click the "➕" (list-plus) icon on any task
- Type your subtask
- Press Enter or click the plus button
- Subtask is added instantly!

### 2. **View Subtasks** 👁️
- Tasks with subtasks show a completion counter (e.g., "2/5 subtasks selesai")
- Click the chevron (⌄) icon to expand/collapse subtasks
- Chevron rotates to indicate open/closed state

### 3. **Complete Subtasks** ✅
- Click the checkbox next to any subtask to mark it complete
- Completed subtasks show with line-through styling
- Progress counter updates automatically

### 4. **Delete Subtasks** 🗑️
- Hover over a subtask to reveal the delete (×) button
- Click to remove the subtask
- Confirmation dialog prevents accidents

### 5. improved AI Text Parsing** 🎨
AI responses now support:
- **Bold text** inside numbered lists
- *Italic text* in bullet points
- `Inline code` within list items
- Nested formatting combinations

## 🎮 How to Use

### Creating a Task with Subtasks:

**Example: Learning the Heart**
1. Create main task: "Mempelajari Anatomi Jantung"
2. Click the "➕" icon on this task
3. Add sub tasks:
   - "Pelajari 4 ruang jantung"
   - "Pahami aliran darah"
   - "Pelajari katup jantung"
   - "Pahami siklus jantung"
4. Check off subtasks as you complete them!

### Using with AI Learning Paths:

When AI generates a learning path, you can:
1. Add the main tasks automatically
2. Then add subtasks to break down each step further

**Example:**
```
Main Task: "Pelajari sistem kardiovaskular"
  ↳ Subtask: Baca materi dasar
  ↳ Subtask: Tonton video anatomi
  ↳ Subtask: Buat catatan
  ↳ Subtask: Kerjakan kuis
```

## 💡 Visual Indicators

### Task Card:
```
[✓] Pelajari Sistem Kardiovaskular          [⌄] [➕] [🗑️]
    📅 10 Feb 2026
    2/4 subtasks selesai ← Progress indicator
```

### Expanded Subtasks:
```
    [✓] Baca materi dasar               [×]
    [✓] Tonton video anatomi            [×]
    [ ] Buat catatan                    [hover to see ×]
    [ ] Kerjakan kuis                   [hover to see ×]
```

## 🎨 UI/UX Features

### Color Coding:
- **Cyan** - Progress indicators and chevron
- **Green** - Completed items (checkboxes)
- **Red** - Delete buttons
- **Slate** - Active add subtask buttons
- **White** - Active text

### Animations:
- Chevron rotates when toggling list
- Delete button fades in on hover
- Smooth transitions between states
- Icons refresh dynamically

### Smart Behavior:
- Enter key adds subtask quickly
- Input clears after adding
- List stays expanded after adding
- Progress updates in real-time

## 🔄 Workflow Integration

### Morning Study Session:
1. Open sidebar → Tasks tab
2. View your learning tasks
3. Expand a task to see subtasks
4. Work through subtasks one by one
5. Check them off as you finish
6. See your progress grow!

### AI-Enhanced Learning:
1. Ask AI: "Buatkan learning path untuk sistem pernapasan"
2. Click "Add All to Tasks"
3. For each task, add detailed subtasks
4. Track your progress through both levels

### Team Study:
1. Create main task: "Group Study Session"
2. Add subtasks for each topic to cover
3. Check off as group completes each section
4. Visual progress keeps everyone motivated

## 📊 Benefits

### Better Organization:
- Break complex topics into manageable pieces
- See the big picture and details
- Track progress at multiple levels

### Improved Focus:
- Work on one subtask at a time
- Clear next steps always visible
- Sense of accomplishment with each check

### Flexible Structure:
- Add subtasks as needed
- Reorganize your learning approach
- Adapt to your study style

## 🚀 Pro Tips

1. **Granular Tasks**: Make subtasks specific (15-30 minutes each)
   - Good: "Read pages 45-52 about heart valves"
   - Not: "Study heart"

2. **Use with Notes**: Click subtask text to remember details, then add notes

3. **Time Boxing**: Add one subtask per study session

4. **Dependencies**: Order subtasks from foundation to advanced

5. **Regular Reviews**: Expand all tasks weekly to review progress

## 🛠️ Technical Features

### Data Structure:
- Subtasks linked to parent tasks
- Cascade delete (deleting task removes subtasks)
- Independent completion states
- Ordered display

### Performance:
- Lazy loading of subtask lists
- Efficient DOM updates
- Minimal re-renders
- Fast API responses

### Security:
- User authorization on all actions
- CSRF protection
- Validated inputs
- Safe HTML escaping

## 🎓 Example Study Plan

### Anatomy of the Heart - Complete Study Plan

**Main Task:** Master Heart Anatomy (0/7)

**Subtasks:**
1. [ ] Review heart structure diagram
2. [ ] Label the 4 chambers
3. [ ] Understand blood flow path
4. [ ] Study heart valves function
5. [ ] Learn coronary arteries
6. [ ] Practice with 3D model
7. [ ] Take practice quiz

Check off each subtask as you complete it, and watch your progress grow! 🎯

## 💬 AI Text Parsing Improvements

The AI now beautifully formats complex responses:

**Before:**
```
1. Pelajari **struktur** jantung - plain text

```

**After:**
```
1. Pelajari **struktur** jantung ← Bold works!
```

- **Bold** in numbered lists ✅
- *Italic* in bullet points ✅  
- `Code` inline everywhere ✅
- Nested combinations ✅

Happy Learning! 📚🧠
